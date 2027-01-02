<?php

declare(strict_types=1);

namespace Didit\Tests\Unit;

use Didit\Core\BinaryContent;
use Didit\Core\Multipart;
use Didit\Core\RawResponse;
use Didit\Exception\NotFoundException;
use Didit\File;
use Didit\Tests\Support\Http;
use Didit\Tests\Support\TestClient;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Multipart uploads, binary responses and 204 results (DESIGN section 8).
 *
 * @internal
 */
final class FilesAndBinaryTest extends TestCase
{
    private const OK = ['request_id' => 'r1', 'status' => 'Approved'];

    private TestClient $support;

    private string $dir;

    protected function setUp(): void
    {
        $this->support = new TestClient();
        $this->dir = sys_get_temp_dir() . '/didit-files-test-' . bin2hex(random_bytes(6));
        self::assertTrue(mkdir($this->dir));
    }

    protected function tearDown(): void
    {
        self::removeTree($this->dir);
    }

    public function testUploadFromAPath(): void
    {
        $path = $this->tempFile('front.png', "\x89PNG\r\n\x1a\nfront-bytes");
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->idVerification->verify([
            'front_image' => File::fromPath($path),
            'back_image' => File::fromPath($path, 'back-side.jpg', 'image/jpeg'),
        ]);

        $request = $this->support->http->lastRequest();
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/v3/id-verification/', $request->getUri()->getPath());
        self::assertSame([
            'front_image' => ["file:front.png:image/png:\x89PNG\r\n\x1a\nfront-bytes"],
            'back_image' => ["file:back-side.jpg:image/jpeg:\x89PNG\r\n\x1a\nfront-bytes"],
        ], Http::multipartFields($request));
    }

    public function testFileFromPathIsReadWhenTheRequestIsSent(): void
    {
        $path = $this->tempFile('doc.pdf', 'old');
        $file = File::fromPath($path);
        file_put_contents($path, 'new');
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->documentAi->analyze(['document' => $file, 'fields' => 'name']);

        self::assertSame(['file:doc.pdf:application/pdf:new'], Http::multipartFields($this->support->http->lastRequest())['document']);
    }

    public function testMissingPathIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        File::fromPath($this->dir . '/missing.jpg');
    }

    public function testUploadFromBytes(): void
    {
        $bytes = implode('', \array_map('chr', range(0, 255)));
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->faceMatch->compare([
            'user_image' => File::fromBytes($bytes, 'selfie.JPG'),
            'ref_image' => File::fromBytes('ref', 'ref.bin', 'image/webp'),
        ]);

        $fields = Http::multipartFields($this->support->http->lastRequest());
        self::assertSame(['file:selfie.JPG:image/jpeg:' . $bytes], $fields['user_image'], 'every byte value survives');
        self::assertSame(['file:ref.bin:image/webp:ref'], $fields['ref_image']);
    }

    public function testBytesWithoutNameOrTypeUseDefaults(): void
    {
        $file = File::fromBytes('abc');

        self::assertSame('file', $file->filename);
        self::assertSame('application/octet-stream', $file->contentType);
    }

    public function testUploadFromAPsr7Stream(): void
    {
        $stream = Utils::streamFor('stream-bytes');
        $stream->read(3); // already partly read: the SDK rewinds
        $named = Utils::streamFor('named-stream');
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->faceMatch->compare([
            'user_image' => $stream,
            'ref_image' => File::fromStream($named, 'ref.png'),
        ]);

        $fields = Http::multipartFields($this->support->http->lastRequest());
        self::assertSame(['file:file:application/octet-stream:stream-bytes'], $fields['user_image']);
        self::assertSame(['file:ref.png:image/png:named-stream'], $fields['ref_image']);
    }

    public function testUploadFromAPhpStreamResource(): void
    {
        $path = $this->tempFile('portrait.webp', 'resource-bytes');
        $handle = fopen($path, 'r');
        self::assertIsResource($handle);
        $memory = fopen('php://memory', 'w+');
        self::assertIsResource($memory);
        fwrite($memory, 'memory-bytes');
        $this->support->http->queueJson(200, self::OK);

        try {
            $this->support->client()->faceMatch->compare([
                'user_image' => $handle,
                'ref_image' => File::fromStream($memory, null, 'image/heic'),
            ]);
        } finally {
            fclose($handle);
            fclose($memory);
        }

        $fields = Http::multipartFields($this->support->http->lastRequest());
        self::assertSame(['file:portrait.webp:image/webp:resource-bytes'], $fields['user_image']);
        self::assertSame(['file:file:image/heic:memory-bytes'], $fields['ref_image']);
    }

    public function testFileFromStreamRejectsAClosedResource(): void
    {
        $handle = fopen('php://memory', 'r');
        self::assertIsResource($handle);
        fclose($handle);

        $this->expectException(\InvalidArgumentException::class);
        File::fromStream($handle);
    }

    public function testMultipartBoundaryAndPartLayout(): void
    {
        $this->support->http->queueJson(200, self::OK);
        $this->support->http->queueJson(200, self::OK);
        $client = $this->support->client();

        $client->faceMatch->compare(['user_image' => File::fromBytes('u', 'u.png'), 'ref_image' => File::fromBytes('r', 'r.png'), 'vendor_data' => 'user-1']);
        $client->faceMatch->compare(['user_image' => File::fromBytes('u', 'u.png'), 'ref_image' => File::fromBytes('r', 'r.png')]);

        [$first, $second] = $this->support->http->requests;
        $boundary = self::boundary($first);
        self::assertNotSame($boundary, self::boundary($second), 'a fresh boundary per request');
        self::assertSame(
            "--{$boundary}\r\n"
            . "Content-Disposition: form-data; name=\"user_image\"; filename=\"u.png\"\r\n"
            . "Content-Type: image/png\r\n\r\n"
            . "u\r\n"
            . "--{$boundary}\r\n"
            . "Content-Disposition: form-data; name=\"ref_image\"; filename=\"r.png\"\r\n"
            . "Content-Type: image/png\r\n\r\n"
            . "r\r\n"
            . "--{$boundary}\r\n"
            . "Content-Disposition: form-data; name=\"vendor_data\"\r\n\r\n"
            . "user-1\r\n"
            . "--{$boundary}--\r\n",
            (string) $first->getBody(),
        );
        self::assertSame(TestClient::API_KEY, $first->getHeaderLine('x-api-key'));
    }

    public function testFileNamesAreEscaped(): void
    {
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->faceMatch->compare([
            'user_image' => File::fromBytes('u', 'résumé.pdf'),
            'ref_image' => File::fromBytes('r', "evil\"\r\nX-Injected: 1.png"),
        ]);

        $body = (string) $this->support->http->lastRequest()->getBody();
        self::assertStringContainsString("Content-Disposition: form-data; name=\"user_image\"; filename=\"résumé.pdf\"; filename*=UTF-8''r%C3%A9sum%C3%A9.pdf\r\nContent-Type: application/pdf\r\n", $body);
        self::assertStringContainsString('filename="evil%22%0D%0AX-Injected: 1.png"', $body);
        self::assertStringNotContainsString("\r\nX-Injected", $body);
    }

    public function testMultipartFieldEncodingThroughAnOperation(): void
    {
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->faceMatch->compare([
            'user_image' => File::fromBytes('u', 'u.png'),
            'ref_image' => File::fromBytes('r', 'r.png'),
            'face_match_score_decline_threshold' => 0.85,
            'rotate_image' => true,
            'save_api_request' => false,
            'metadata' => ['user' => ['id' => 42, 'tags' => ['a', 'b']], 'flow' => 'onboarding'],
        ]);

        $request = $this->support->http->lastRequest();
        self::assertSame([
            'user_image' => ['file:u.png:image/png:u'],
            'ref_image' => ['file:r.png:image/png:r'],
            'face_match_score_decline_threshold' => ['0.85'],
            'rotate_image' => ['true'],
            'save_api_request' => ['false'],
            'metadata' => ['{"user":{"id":42,"tags":["a","b"]},"flow":"onboarding"}'],
        ], Http::multipartFields($request), 'booleans as true/false, objects as one JSON text field');
        self::assertStringContainsString("Content-Disposition: form-data; name=\"metadata\"\r\n\r\n{", (string) $request->getBody(), 'text parts carry no content type');
    }

    public function testMultipartEncodingRules(): void
    {
        $body = Multipart::encode([
            'vendor_data' => null,
            'count' => 3,
            'ratio' => 1.0,
            'labels' => ['first', 'second', 3, true],
            'files' => [File::fromBytes('a', 'a.png'), File::fromBytes('b', 'b.png')],
            'objects' => [['k' => 1], ['k' => 2]],
            'metadata' => [],
            'captured_at' => new \DateTimeImmutable('2026-03-01T12:00:00+02:00'),
        ], 'B');

        self::assertSame(
            self::textPart('count', '3')
            . self::textPart('ratio', '1.0')
            . self::textPart('labels', 'first') . self::textPart('labels', 'second') . self::textPart('labels', '3') . self::textPart('labels', 'true')
            . "--B\r\nContent-Disposition: form-data; name=\"files\"; filename=\"a.png\"\r\nContent-Type: image/png\r\n\r\na\r\n"
            . "--B\r\nContent-Disposition: form-data; name=\"files\"; filename=\"b.png\"\r\nContent-Type: image/png\r\n\r\nb\r\n"
            . self::textPart('objects', '[{"k":1},{"k":2}]')
            . self::textPart('captured_at', '2026-03-01T12:00:00+02:00')
            . "--B--\r\n",
            $body,
            'null and empty lists are left out, lists of scalars and files repeat, lists of objects are JSON',
        );
        self::assertTrue(Multipart::containsFile(['files' => [File::fromBytes('a')]]), 'a file inside a list counts');
        self::assertFalse(Multipart::containsFile(['metadata' => ['nested' => File::fromBytes('a')]]), 'only top-level files and lists of files');
    }

    public function testEmptyObjectFieldIsSentAsAnEmptyJsonObject(): void
    {
        $this->support->http->queueJson(200, self::OK);

        $this->support->client()->passiveLiveness->check([
            'user_image' => File::fromBytes('u', 'u.png'),
            'metadata' => [],
        ]);

        self::assertSame([
            'user_image' => ['file:u.png:image/png:u'],
            'metadata' => ['{}'],
        ], Http::multipartFields($this->support->http->lastRequest()), 'the same input sends {} in a JSON body');
        self::assertSame(
            self::textPart('metadata', '{}') . "--B--\r\n",
            Multipart::encode(['metadata' => [], 'labels' => []], 'B', ['metadata' => ['o']]),
            'an empty list still has no multipart form',
        );
    }

    public function testJsonOrMultipartOperationStaysJsonWithoutFiles(): void
    {
        $this->support->http->queueJson(200, ['color_primary' => '#112233']);

        $this->support->client()->customization->update(['color_primary' => '#112233', 'skip_welcome_screen' => true]);

        $request = $this->support->http->lastRequest();
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
        self::assertSame('{"color_primary":"#112233","skip_welcome_screen":true}', (string) $request->getBody());
    }

    public function testJsonOrMultipartOperationSwitchesToMultipartWithAFile(): void
    {
        $memory = fopen('php://memory', 'w+');
        self::assertIsResource($memory);
        fwrite($memory, 'favicon-bytes');
        $this->support->http->queueJson(200, []);
        $this->support->http->queueJson(200, []);
        $client = $this->support->client();

        $client->customization->update(['color_primary' => '#112233', 'skip_welcome_screen' => true, 'image_square' => File::fromBytes('logo', 'logo.png')]);
        $client->customization->update(['image_favicon' => $memory]);
        fclose($memory);

        [$withFile, $withResource] = $this->support->http->requests;
        self::assertStringStartsWith('multipart/form-data; boundary=', $withFile->getHeaderLine('Content-Type'));
        self::assertSame([
            'color_primary' => ['#112233'],
            'skip_welcome_screen' => ['true'],
            'image_square' => ['file:logo.png:image/png:logo'],
        ], Http::multipartFields($withFile));
        self::assertSame(['image_favicon' => ['file:file:application/octet-stream:favicon-bytes']], Http::multipartFields($withResource));
    }

    public function testFileInAJsonOnlyOperationIsRejectedBeforeSending(): void
    {
        $client = $this->support->client();

        foreach ([File::fromBytes('x', 'x.png'), Utils::streamFor('x')] as $file) {
            $error = self::thrown(static fn () => $client->sessions->create(['workflow_id' => 'wf', 'metadata' => ['scan' => $file]]));

            self::assertInstanceOf(\InvalidArgumentException::class, $error);
            self::assertStringContainsString('multipart', $error->getMessage());
        }
        self::assertSame([], $this->support->http->requests);
    }

    public function testBinaryResponse(): void
    {
        $pdf = "%PDF-1.7\n\x00\x01\x02{\"not\":\"json\"}\n%%EOF";
        $this->support->http->queue(200, $pdf, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="session-abc.pdf"', 'X-Request-Id' => 'req_pdf']);

        $result = $this->support->client()->sessions->generatePdf('abc');

        $request = $this->support->http->lastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/v3/session/abc/generate-pdf/', $request->getUri()->getPath());
        self::assertSame('application/pdf, application/json', $request->getHeaderLine('Accept'));
        self::assertFalse($request->hasHeader('Content-Type'));
        self::assertSame($pdf, $result->contents());
        self::assertSame($pdf, $result->contents(), 'contents can be read twice');
        self::assertSame($pdf, $result->stream()->getContents(), 'the stream is rewound');
        self::assertSame('application/pdf', $result->contentType());
        self::assertSame('session-abc.pdf', $result->filename());
        self::assertSame('req_pdf', $result->rawResponse()->requestId);
        self::assertSame(200, $result->rawResponse()->status);

        $target = $this->dir . '/saved.pdf';
        $result->saveTo($target);
        self::assertSame($pdf, file_get_contents($target));
    }

    public function testSaveToPreservesExistingDestinationWhenUncachedSeekableStreamThrowsMidway(): void
    {
        $target = $this->tempFile('existing.bin', 'original-destination-bytes');
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($target, 0640));
        }

        // Throws on the 2nd read (after 64 KiB) and on the 4th read (after spilling php://temp to disk).
        foreach ([1, 3] as $failAfterReads) {
            $fixture = self::syntheticSeekableStream(
                totalBytes: 256 * 1024,
                failAfterReads: $failAfterReads,
            );
            $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
            $binary = BinaryContent::fromResponse($raw);

            $error = self::thrown(static fn () => $binary->saveTo($target));

            self::assertInstanceOf(\RuntimeException::class, $error);
            self::assertSame('mid-stream read failure', $error->getMessage());
            self::assertCount($failAfterReads + 1, ($fixture['readLengths'])());
            self::assertSame('original-destination-bytes', file_get_contents($target));
            if ('/' === \DIRECTORY_SEPARATOR) {
                clearstatcache(true, $target);
                $perms = fileperms($target);
                self::assertIsInt($perms);
                self::assertSame(0640, $perms & 0777);
            }
            self::assertFalse($raw->hasCachedBody());
            self::assertSame(['.', '..', 'existing.bin'], scandir($this->dir));
        }
    }

    public function testSaveToPreservesHardLinksInodeAndFileMode(): void
    {
        $primary = $this->tempFile('hardlink-a.bin', 'original-hardlink-bytes');
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($primary, 0640));
        }
        $hardLink = $this->dir . '/hardlink-b.bin';
        self::assertTrue(link($primary, $hardLink));
        clearstatcache(true, $primary);
        clearstatcache(true, $hardLink);
        $inodeBefore = fileinode($primary);
        self::assertIsInt($inodeBefore);
        self::assertSame($inodeBefore, fileinode($hardLink));

        // Throwing on the second read leaves both hard-linked names untouched.
        $failingFixture = self::syntheticSeekableStream(totalBytes: 256 * 1024, failAfterReads: 1);
        $failingRaw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $failingFixture['stream']));
        $failingError = self::thrown(static fn () => BinaryContent::fromResponse($failingRaw)->saveTo($primary));
        self::assertInstanceOf(\RuntimeException::class, $failingError);
        self::assertSame('mid-stream read failure', $failingError->getMessage());
        self::assertSame('original-hardlink-bytes', file_get_contents($primary));
        self::assertSame('original-hardlink-bytes', file_get_contents($hardLink));

        // Writing in place keeps the inode, updates both hard links, and preserves file mode.
        $size = 150 * 1024 + 29;
        $expectedHash = self::syntheticStreamHash($size);
        $fixture = self::syntheticSeekableStream(totalBytes: $size);
        $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
        BinaryContent::fromResponse($raw)->saveTo($primary);

        clearstatcache(true, $primary);
        clearstatcache(true, $hardLink);
        self::assertSame(0, ($fixture['getContentsCalls'])());
        self::assertFalse($raw->hasCachedBody());
        self::assertSame($expectedHash, hash_file('sha256', $primary));
        self::assertSame($expectedHash, hash_file('sha256', $hardLink));
        self::assertSame($inodeBefore, fileinode($primary));
        self::assertSame($inodeBefore, fileinode($hardLink));
        if ('/' === \DIRECTORY_SEPARATOR) {
            $perms = fileperms($primary);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777);
        }

        // Overwriting a writable file inside a non-writable directory succeeds in place.
        if ('/' === \DIRECTORY_SEPARATOR && (!\function_exists('posix_geteuid') || 0 !== posix_geteuid())) {
            $lockedDir = $this->dir . '/locked-dir';
            self::assertTrue(mkdir($lockedDir));
            $lockedFile = $lockedDir . '/target.bin';
            self::assertNotFalse(file_put_contents($lockedFile, 'before'));
            self::assertTrue(chmod($lockedFile, 0640));
            self::assertTrue(chmod($lockedDir, 0555));

            try {
                $lockedRaw = new RawResponse(new Response(200, [], self::syntheticSeekableStream(80 * 1024)['stream']));
                BinaryContent::fromResponse($lockedRaw)->saveTo($lockedFile);
                self::assertSame(self::syntheticStreamHash(80 * 1024), hash_file('sha256', $lockedFile));
                clearstatcache(true, $lockedFile);
                $lockedPerms = fileperms($lockedFile);
                self::assertIsInt($lockedPerms);
                self::assertSame(0640, $lockedPerms & 0777);
            } finally {
                chmod($lockedDir, 0700);
            }
        }
    }

    public function testSaveToThrowsOnEmptyReadBeforeEofAndPreservesExistingDestination(): void
    {
        $target = $this->tempFile('existing-empty-read.bin', 'original-destination-bytes');
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($target, 0640));
        }

        $stream = new class implements StreamInterface {
            /** @var list<string> */
            private array $reads;

            private int $index = 0;

            public function __construct()
            {
                $this->reads = [
                    str_repeat('A', 65536),
                    '',
                    str_repeat('B', 1024),
                ];
            }

            public function __toString(): string
            {
                $this->rewind();

                return $this->getContents();
            }

            public function close(): void
            {
            }

            public function detach()
            {
                return null;
            }

            public function getSize(): int
            {
                return 65536 + 1024;
            }

            public function tell(): int
            {
                $bytes = 0;
                for ($i = 0; $i < $this->index && $i < \count($this->reads); ++$i) {
                    $bytes += \strlen($this->reads[$i]);
                }

                return $bytes;
            }

            public function eof(): bool
            {
                return $this->index >= \count($this->reads);
            }

            public function isSeekable(): bool
            {
                return true;
            }

            public function seek(int $offset, int $whence = \SEEK_SET): void
            {
                if (0 === $offset && \SEEK_SET === $whence) {
                    $this->rewind();

                    return;
                }

                throw new \RuntimeException('Unsupported seek.');
            }

            public function rewind(): void
            {
                $this->index = 0;
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                throw new \RuntimeException('Stream is not writable.');
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                if ($this->index >= \count($this->reads)) {
                    return '';
                }

                return $this->reads[$this->index++];
            }

            public function getContents(): string
            {
                $out = '';
                while (!$this->eof()) {
                    $out .= $this->read(65536);
                }

                return $out;
            }

            public function getMetadata(?string $key = null)
            {
                return null === $key ? [] : null;
            }
        };

        $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $stream));
        $binary = BinaryContent::fromResponse($raw);

        $error = self::thrown(static fn () => $binary->saveTo($target));

        self::assertInstanceOf(\RuntimeException::class, $error);
        self::assertSame('original-destination-bytes', file_get_contents($target));
        if ('/' === \DIRECTORY_SEPARATOR) {
            clearstatcache(true, $target);
            $perms = fileperms($target);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777);
        }
        self::assertFalse($raw->hasCachedBody());
        self::assertSame(['.', '..', 'existing-empty-read.bin'], scandir($this->dir));

        // Genuine EOF empty reads (exact 64 KiB and 0-byte resource-backed streams where feof() flips on the empty read) still succeed.
        foreach (['exact-chunk.bin' => str_repeat('X', 65536), 'zero-bytes.bin' => ''] as $name => $payload) {
            $okRaw = new RawResponse(new Response(200, [], Utils::streamFor($payload)));
            $okTarget = $this->dir . '/' . $name;
            BinaryContent::fromResponse($okRaw)->saveTo($okTarget);
            self::assertFalse($okRaw->hasCachedBody());
            self::assertSame($payload, file_get_contents($okTarget));
        }
    }

    public function testSaveToWritesThroughExistingSymlinkDestination(): void
    {
        $reportsDir = $this->dir . '/reports';
        self::assertTrue(mkdir($reportsDir));

        $target = $reportsDir . '/current.pdf';
        self::assertNotFalse(file_put_contents($target, 'stale-report-bytes'));
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($target, 0640));
        }

        $relativeTarget = 'reports' . \DIRECTORY_SEPARATOR . 'current.pdf';
        $link = $this->dir . '/latest.pdf';
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(symlink($relativeTarget, $link));
        } elseif (!@symlink($relativeTarget, $link)) {
            self::markTestSkipped('Symbolic links are not supported in this environment.');
        }

        // Mid-stream failure through the symlink preserves both the link and its target.
        $failingFixture = self::syntheticSeekableStream(totalBytes: 256 * 1024, failAfterReads: 2);
        $failingRaw = new RawResponse(new Response(200, ['Content-Type' => 'application/pdf'], $failingFixture['stream']));
        $failingError = self::thrown(static fn () => BinaryContent::fromResponse($failingRaw)->saveTo($link));

        self::assertInstanceOf(\RuntimeException::class, $failingError);
        self::assertSame('mid-stream read failure', $failingError->getMessage());
        self::assertTrue(is_link($link));
        self::assertSame(realpath($target), realpath($link));
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertSame($relativeTarget, readlink($link));
        }
        self::assertSame('stale-report-bytes', file_get_contents($target));
        self::assertFalse($failingRaw->hasCachedBody());

        // Successful save writes through the symlink: the link survives and reports/current.pdf receives the download.
        $size = 150 * 1024 + 17;
        $expectedHash = self::syntheticStreamHash($size);
        $fixture = self::syntheticSeekableStream(totalBytes: $size);
        $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/pdf'], $fixture['stream']));
        BinaryContent::fromResponse($raw)->saveTo($link);

        clearstatcache(true, $link);
        clearstatcache(true, $target);
        self::assertTrue(is_link($link), 'symlink directory entry must survive');
        self::assertSame(realpath($target), realpath($link));
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertSame($relativeTarget, readlink($link));
        }
        self::assertSame($expectedHash, hash_file('sha256', $target), 'resolved target receives the download');
        self::assertSame($expectedHash, hash_file('sha256', $link));
        self::assertSame(0, ($fixture['getContentsCalls'])());
        self::assertFalse($raw->hasCachedBody());
        if ('/' === \DIRECTORY_SEPARATOR) {
            $perms = fileperms($target);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777);
        }

        // Saving via a file:// URI pointing at the symlink also writes through it.
        $uriSize = 70 * 1024 + 5;
        $uriRaw = new RawResponse(new Response(200, ['Content-Type' => 'application/pdf'], self::syntheticSeekableStream($uriSize)['stream']));
        BinaryContent::fromResponse($uriRaw)->saveTo(self::fileUri($link));

        clearstatcache(true, $link);
        self::assertTrue(is_link($link));
        self::assertSame(realpath($target), realpath($link));
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertSame($relativeTarget, readlink($link));
        }
        self::assertSame(self::syntheticStreamHash($uriSize), hash_file('sha256', $target));
        self::assertFalse($uriRaw->hasCachedBody());

        // Dangling symlink creates the resolved target while preserving the link (and leaves no target on mid-stream failure).
        $danglingRelative = 'reports' . \DIRECTORY_SEPARATOR . 'next.pdf';
        $danglingTarget = $reportsDir . '/next.pdf';
        $danglingLink = $this->dir . '/next.pdf';
        self::assertTrue(symlink($danglingRelative, $danglingLink));

        $danglingFailRaw = new RawResponse(new Response(200, [], self::syntheticSeekableStream(256 * 1024, failAfterReads: 2)['stream']));
        $danglingFailError = self::thrown(static fn () => BinaryContent::fromResponse($danglingFailRaw)->saveTo($danglingLink));
        self::assertInstanceOf(\RuntimeException::class, $danglingFailError);
        self::assertSame('mid-stream read failure', $danglingFailError->getMessage());
        self::assertTrue(is_link($danglingLink));
        self::assertFalse(file_exists($danglingTarget));

        $danglingRaw = new RawResponse(new Response(200, [], Utils::streamFor('fresh-linked-bytes')));
        BinaryContent::fromResponse($danglingRaw)->saveTo($danglingLink);
        clearstatcache(true, $danglingLink);
        clearstatcache(true, $danglingTarget);
        self::assertTrue(is_link($danglingLink));
        self::assertSame(realpath($danglingTarget), realpath($danglingLink));
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertSame($danglingRelative, readlink($danglingLink));
        }
        self::assertSame('fresh-linked-bytes', file_get_contents($danglingTarget));

        // Symlink loop fails cleanly with the original path in the exception message.
        $loopA = $this->dir . '/loop-a.pdf';
        $loopB = $this->dir . '/loop-b.pdf';
        self::assertTrue(symlink('loop-b.pdf', $loopA));
        self::assertTrue(symlink('loop-a.pdf', $loopB));

        $loopBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], Utils::streamFor('bytes'))));
        $loopError = self::thrown(static fn () => $loopBinary->saveTo($loopA));
        self::assertInstanceOf(\RuntimeException::class, $loopError);
        self::assertSame(\sprintf('Could not write "%s".', $loopA), $loopError->getMessage());
        self::assertTrue(is_link($loopA));

        // No leftover staging temp files remain in either directory.
        foreach ([$this->dir, $reportsDir] as $dir) {
            $entries = scandir($dir);
            self::assertIsArray($entries);
            foreach ($entries as $entry) {
                self::assertStringNotContainsString('.didit-download-', $entry);
            }
        }
    }

    public function testSaveToStagesLocalUriSchemeAndLocalWrapperDestinations(): void
    {
        $existingFileUri = $this->tempFile('existing-uri.bin', 'original-uri-bytes');
        $existingFilter = $this->tempFile('existing-filter.txt', 'original-filter-bytes');
        $existingFilterFile = $this->tempFile('existing-filter-file.txt', 'original-filter-file-bytes');
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($existingFileUri, 0640));
            self::assertTrue(chmod($existingFilter, 0640));
            self::assertTrue(chmod($existingFilterFile, 0640));
        }

        $missingFileUri = $this->dir . '/missing-uri.bin';
        $missingFilter = $this->dir . '/missing-filter.txt';

        $failingTargets = [
            [self::fileUri($existingFileUri), $existingFileUri, 'original-uri-bytes'],
            [self::fileUri($existingFileUri, 'FILE'), $existingFileUri, 'original-uri-bytes'],
            [self::fileUri($existingFileUri, 'file', 'localhost'), $existingFileUri, 'original-uri-bytes'],
            ['php://filter/write=string.toupper/resource=' . $existingFilter, $existingFilter, 'original-filter-bytes'],
            ['php://filter/write=string.toupper/resource=' . self::fileUri($existingFilterFile), $existingFilterFile, 'original-filter-file-bytes'],
        ];

        $hasZlib = \in_array('compress.zlib', stream_get_wrappers(), true);
        $existingZlib = null;
        if ($hasZlib) {
            $existingZlib = $this->tempFile('existing-zlib.gz', 'original-zlib-bytes');
            if ('/' === \DIRECTORY_SEPARATOR) {
                self::assertTrue(chmod($existingZlib, 0640));
            }
            $failingTargets[] = ['compress.zlib://' . $existingZlib, $existingZlib, 'original-zlib-bytes'];
        }

        foreach ($failingTargets as [$uri, $localPath, $expectedOriginal]) {
            $fixture = self::syntheticSeekableStream(totalBytes: 256 * 1024, failAfterReads: 2);
            $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
            $binary = BinaryContent::fromResponse($raw);

            $error = self::thrown(static fn () => $binary->saveTo($uri));
            self::assertInstanceOf(\RuntimeException::class, $error, $uri);
            self::assertSame('mid-stream read failure', $error->getMessage(), $uri);
            self::assertSame($expectedOriginal, file_get_contents($localPath), $uri . ' preserves existing destination on mid-stream failure');
            self::assertFalse($raw->hasCachedBody(), $uri);
            if ('/' === \DIRECTORY_SEPARATOR) {
                clearstatcache(true, $localPath);
                $perms = fileperms($localPath);
                self::assertIsInt($perms);
                self::assertSame(0640, $perms & 0777, $uri . ' preserves existing permissions');
            }
        }

        foreach ([
            [self::fileUri($missingFileUri), $missingFileUri],
            ['php://filter/write=string.toupper/resource=' . $missingFilter, $missingFilter],
        ] as [$uri, $localPath]) {
            $fixture = self::syntheticSeekableStream(totalBytes: 256 * 1024, failAfterReads: 2);
            $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
            $binary = BinaryContent::fromResponse($raw);

            $error = self::thrown(static fn () => $binary->saveTo($uri));
            self::assertInstanceOf(\RuntimeException::class, $error, $uri);
            self::assertSame('mid-stream read failure', $error->getMessage(), $uri);
            self::assertFalse(file_exists($localPath), $uri . ' leaves no partial file when destination did not exist');
        }

        // Successful saves through file://, php://filter and compress.zlib:// stream without caching and preserve behavior.
        $size = 150 * 1024 + 13;
        $expectedHash = self::syntheticStreamHash($size);
        foreach ([self::fileUri($existingFileUri), self::fileUri($existingFileUri, 'file', 'localhost'), self::fileUri($missingFileUri, 'FILE')] as $uri) {
            $fixture = self::syntheticSeekableStream(totalBytes: $size);
            $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
            $binary = BinaryContent::fromResponse($raw);
            $binary->saveTo($uri);

            $dest = str_contains($uri, 'missing-uri.bin') ? $missingFileUri : $existingFileUri;
            self::assertSame(0, ($fixture['getContentsCalls'])(), $uri);
            self::assertFalse($raw->hasCachedBody(), $uri);
            self::assertSame($expectedHash, hash_file('sha256', $dest), $uri);
        }
        if ('/' === \DIRECTORY_SEPARATOR) {
            clearstatcache(true, $existingFileUri);
            $perms = fileperms($existingFileUri);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777);
        }

        $textPayload = str_repeat('hello-didit-', 12000);
        $filterRaw = new RawResponse(new Response(200, ['Content-Type' => 'text/plain'], Utils::streamFor($textPayload)));
        $filterBinary = BinaryContent::fromResponse($filterRaw);
        $filterBinary->saveTo('php://filter/write=string.toupper/resource=' . $existingFilter);
        self::assertFalse($filterRaw->hasCachedBody());
        self::assertSame(strtoupper($textPayload), file_get_contents($existingFilter));
        if ('/' === \DIRECTORY_SEPARATOR) {
            clearstatcache(true, $existingFilter);
            $perms = fileperms($existingFilter);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777);
        }

        if (null !== $existingZlib) {
            $zlibRaw = new RawResponse(new Response(200, ['Content-Type' => 'text/plain'], Utils::streamFor($textPayload)));
            $zlibBinary = BinaryContent::fromResponse($zlibRaw);
            $zlibBinary->saveTo('compress.zlib://' . $existingZlib);
            self::assertFalse($zlibRaw->hasCachedBody());
            self::assertSame($textPayload, file_get_contents('compress.zlib://' . $existingZlib));
            if ('/' === \DIRECTORY_SEPARATOR) {
                clearstatcache(true, $existingZlib);
                $perms = fileperms($existingZlib);
                self::assertIsInt($perms);
                self::assertSame(0640, $perms & 0777);
            }
        }

        // Invalid or non-writable file:// targets report the original URI in the exception message.
        $simpleBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], Utils::streamFor('bytes'))));
        foreach (['file://example.com/out.bin', self::fileUri($this->dir . '/missing-parent/out.bin')] as $badUri) {
            $error = self::thrown(static fn () => $simpleBinary->saveTo($badUri));
            self::assertInstanceOf(\RuntimeException::class, $error);
            self::assertSame(\sprintf('Could not write "%s".', $badUri), $error->getMessage());
        }

        // No leftover staging temp files remain in the directory.
        $entries = scandir($this->dir);
        self::assertIsArray($entries);
        foreach ($entries as $entry) {
            self::assertStringNotContainsString('.didit-download-', $entry);
        }
    }

    public function testSaveToStreamsUncachedSeekableBodyInBoundedChunksAndAllowsSubsequentReads(): void
    {
        $totalBytes = 8 * 1024 * 1024; // 8 MiB
        $fixture = self::syntheticSeekableStream(totalBytes: $totalBytes);
        // Advance the stream partway so saveTo must rewind it first.
        $fixture['stream']->read(17);
        ($fixture['resetReads'])();

        $raw = new RawResponse(new Response(200, ['Content-Type' => 'application/octet-stream'], $fixture['stream']));
        $binary = BinaryContent::fromResponse($raw);

        $target = $this->tempFile('replace.bin', 'old-bytes');
        if ('/' === \DIRECTORY_SEPARATOR) {
            self::assertTrue(chmod($target, 0640));
        }

        gc_collect_cycles();
        if (\function_exists('memory_reset_peak_usage')) {
            memory_reset_peak_usage();
        }
        $peakBefore = memory_get_peak_usage(false);
        $retainedBefore = memory_get_usage(false);

        $binary->saveTo($target);

        $peakIncrease = memory_get_peak_usage(false) - $peakBefore;
        $retainedIncrease = memory_get_usage(false) - $retainedBefore;

        $readLengths = ($fixture['readLengths'])();
        self::assertSame(0, ($fixture['getContentsCalls'])(), 'uncached seekable saveTo must not buffer via getContents()');
        self::assertFalse($raw->hasCachedBody(), 'uncached seekable saveTo must not retain body string');
        self::assertNotEmpty($readLengths);
        self::assertSame([65536], array_values(array_unique($readLengths)), 'reads in 64 KiB chunks');
        self::assertLessThan(1024 * 1024, $peakIncrease, '8 MiB save stays well below 1 MiB peak memory growth');
        self::assertLessThan(1024 * 1024, $retainedIncrease, '8 MiB save retains no full-body string');
        self::assertSame($totalBytes, filesize($target));
        self::assertSame(self::syntheticStreamHash($totalBytes), hash_file('sha256', $target));
        if ('/' === \DIRECTORY_SEPARATOR) {
            clearstatcache(true, $target);
            $perms = fileperms($target);
            self::assertIsInt($perms);
            self::assertSame(0640, $perms & 0777, 'existing file permissions are preserved');
        }

        // Subsequent reads on the same BinaryContent still work (saveTo, stream, contents).
        $smallSize = 150 * 1024 + 37;
        $smallStream = self::syntheticSeekableStream(totalBytes: $smallSize)['stream'];
        $smallRaw = new RawResponse(new Response(200, ['Content-Type' => 'application/pdf'], $smallStream));
        $smallBinary = BinaryContent::fromResponse($smallRaw);

        $firstCopy = $this->dir . '/first.bin';
        $secondCopy = $this->dir . '/second.bin';
        $smallBinary->saveTo($firstCopy);
        $smallBinary->saveTo($secondCopy);

        $expectedHash = self::syntheticStreamHash($smallSize);
        self::assertFalse($smallRaw->hasCachedBody());
        self::assertSame($expectedHash, hash_file('sha256', $firstCopy));
        self::assertSame($expectedHash, hash_file('sha256', $secondCopy));
        self::assertSame($expectedHash, hash('sha256', $smallBinary->stream()->getContents()));
        self::assertSame($expectedHash, hash('sha256', $smallBinary->contents()));
        self::assertTrue($smallRaw->hasCachedBody());

        // Empty uncached seekable stream produces a 0-byte file.
        $emptyBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], self::syntheticSeekableStream(0)['stream'])));
        $emptyTarget = $this->dir . '/empty.bin';
        $emptyBinary->saveTo($emptyTarget);
        self::assertSame('', file_get_contents($emptyTarget));

        // Character devices such as /dev/null work through the same write path.
        if ('/' === \DIRECTORY_SEPARATOR && file_exists('/dev/null')) {
            $devNullBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], self::syntheticSeekableStream(1024)['stream'])));
            $devNullBinary->saveTo('/dev/null');
            self::assertFalse($devNullBinary->rawResponse()->hasCachedBody());
        }
    }

    public function testSaveToPreservesCachedBodyAndNonSeekableBehavior(): void
    {
        $payload = random_bytes(140 * 1024 + 19);

        // Cached body: saveTo writes the cached string without touching the stream again.
        $cachedFixture = self::syntheticSeekableStream(totalBytes: 1024);
        $cachedRaw = new RawResponse(new Response(200, [], $cachedFixture['stream']));
        $cachedBinary = BinaryContent::fromResponse($cachedRaw);
        $expectedCached = $cachedBinary->contents();
        self::assertTrue($cachedRaw->hasCachedBody());
        self::assertSame(1, ($cachedFixture['getContentsCalls'])());
        ($cachedFixture['resetReads'])();

        $cachedTarget = $this->dir . '/cached.bin';
        $cachedBinary->saveTo($cachedTarget);
        self::assertSame($expectedCached, file_get_contents($cachedTarget));
        self::assertSame([], ($cachedFixture['readLengths'])(), 'cached saveTo does not re-read the stream');
        self::assertSame(1, ($cachedFixture['getContentsCalls'])());

        // Non-seekable stream: saveTo buffers via RawResponse::body() so repeated reads succeed.
        $nonSeekable = new class($payload) implements StreamInterface {
            private int $offset = 0;

            public function __construct(private readonly string $data)
            {
            }

            public function __toString(): string
            {
                return $this->getContents();
            }

            public function close(): void
            {
            }

            public function detach()
            {
                return null;
            }

            public function getSize(): ?int
            {
                return null;
            }

            public function tell(): int
            {
                return $this->offset;
            }

            public function eof(): bool
            {
                return $this->offset >= \strlen($this->data);
            }

            public function isSeekable(): bool
            {
                return false;
            }

            public function seek(int $offset, int $whence = \SEEK_SET): void
            {
                throw new \RuntimeException('Stream is not seekable.');
            }

            public function rewind(): void
            {
                throw new \RuntimeException('Stream is not seekable.');
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                throw new \RuntimeException('Stream is not writable.');
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                $chunk = substr($this->data, $this->offset, $length);
                $this->offset += \strlen($chunk);

                return $chunk;
            }

            public function getContents(): string
            {
                $rest = substr($this->data, $this->offset);
                $this->offset = \strlen($this->data);

                return $rest;
            }

            public function getMetadata(?string $key = null)
            {
                return null === $key ? [] : null;
            }
        };

        $nonSeekableRaw = new RawResponse(new Response(200, [], $nonSeekable));
        $nonSeekableBinary = BinaryContent::fromResponse($nonSeekableRaw);

        $firstNonSeekable = $this->dir . '/non-seekable-1.bin';
        $secondNonSeekable = $this->dir . '/non-seekable-2.bin';
        $nonSeekableBinary->saveTo($firstNonSeekable);
        self::assertTrue($nonSeekableRaw->hasCachedBody());
        self::assertSame($payload, file_get_contents($firstNonSeekable));
        self::assertSame($payload, $nonSeekableBinary->contents());
        $nonSeekableBinary->saveTo($secondNonSeekable);
        self::assertSame($payload, file_get_contents($secondNonSeekable));
    }

    public function testSaveToHandlesPartialWritesAndWriteFailuresAndClosesHandleInFinally(): void
    {
        $payload = random_bytes(140 * 1024 + 513);
        $scheme = 'didittestwrite';
        $wrapper = new class {
            public static string $buffer = '';

            public static int $openCalls = 0;

            public static int $writeCalls = 0;

            public static int $closeCalls = 0;

            public static bool $failOpen = false;

            public static bool $failWrite = false;

            public static int $partialChunkLimit = 1000;

            private bool $pauseNext = false;

            /** @var resource|null */
            public $context;

            public static function reset(string $initialBuffer = ''): void
            {
                self::$buffer = $initialBuffer;
                self::$openCalls = 0;
                self::$writeCalls = 0;
                self::$closeCalls = 0;
                self::$failOpen = false;
                self::$failWrite = false;
                self::$partialChunkLimit = 1000;
            }

            public function stream_open(string $path, string $mode, int $options, ?string &$openedPath): bool
            {
                ++self::$openCalls;
                $this->pauseNext = false;
                if (self::$failOpen) {
                    return false;
                }
                if (str_starts_with($mode, 'w')) {
                    self::$buffer = '';
                }

                return true;
            }

            public function stream_write(string $data): int
            {
                ++self::$writeCalls;
                if (self::$failWrite) {
                    return 0;
                }
                // Return 0 immediately after a short write so PHP's fwrite() returns a true
                // partial byte count back to BinaryContent::writeAll().
                if ($this->pauseNext) {
                    $this->pauseNext = false;

                    return 0;
                }
                $accepted = min(self::$partialChunkLimit, \strlen($data));
                self::$buffer .= substr($data, 0, $accepted);
                $this->pauseNext = $accepted < \strlen($data);

                return $accepted;
            }

            public function stream_close(): void
            {
                ++self::$closeCalls;
            }
        };

        $wrapperClass = $wrapper::class;
        self::assertTrue(stream_wrapper_register($scheme, $wrapperClass));

        try {
            // A source that throws on the second read never opens the truncating wrapper and leaves its old content untouched.
            $wrapperClass::reset('existing-wrapper-bytes');
            $failingFixture = self::syntheticSeekableStream(totalBytes: 256 * 1024, failAfterReads: 1);
            $failingRaw = new RawResponse(new Response(200, [], $failingFixture['stream']));
            $midStreamError = self::thrown(static fn () => BinaryContent::fromResponse($failingRaw)->saveTo($scheme . '://truncating.bin'));
            self::assertInstanceOf(\RuntimeException::class, $midStreamError);
            self::assertSame('mid-stream read failure', $midStreamError->getMessage());
            self::assertCount(2, ($failingFixture['readLengths'])());
            self::assertSame(0, $wrapperClass::$openCalls, 'truncating destination is not opened before source finishes');
            self::assertSame(0, $wrapperClass::$writeCalls);
            self::assertSame(0, $wrapperClass::$closeCalls);
            self::assertSame('existing-wrapper-bytes', $wrapperClass::$buffer);
            self::assertFalse($failingRaw->hasCachedBody());

            // Partial writes across multiple 64 KiB chunks truncate and replace old content, preserve exact bytes, and close handle.
            $wrapperClass::reset('existing-wrapper-bytes');
            $binary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], Utils::streamFor($payload))));
            $binary->saveTo($scheme . '://partial.bin');
            self::assertSame(1, $wrapperClass::$openCalls);
            self::assertSame($payload, $wrapperClass::$buffer);
            self::assertGreaterThan(100, $wrapperClass::$writeCalls);
            self::assertSame(1, $wrapperClass::$closeCalls);

            // fwrite returning 0 throws RuntimeException and still closes the destination handle.
            $wrapperClass::reset();
            $wrapperClass::$failWrite = true;
            $writeError = self::thrown(static fn () => $binary->saveTo($scheme . '://fail-write.bin'));
            self::assertInstanceOf(\RuntimeException::class, $writeError);
            self::assertStringContainsString('Could not write', $writeError->getMessage());
            self::assertSame(1, $wrapperClass::$closeCalls, 'destination handle is closed in finally on write failure');

            // fopen failure on stream URI throws RuntimeException.
            $wrapperClass::reset();
            $wrapperClass::$failOpen = true;
            $openError = self::thrown(static fn () => $binary->saveTo($scheme . '://fail-open.bin'));
            self::assertInstanceOf(\RuntimeException::class, $openError);
            self::assertStringContainsString('Could not write', $openError->getMessage());
            self::assertSame(0, $wrapperClass::$closeCalls);
        } finally {
            stream_wrapper_unregister($scheme);
        }

        // Local filesystem write failures.
        $localBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], Utils::streamFor('bytes'))));

        foreach ([$this->dir, $this->dir . '/missing-parent/out.bin'] as $badPath) {
            $error = self::thrown(static fn () => $localBinary->saveTo($badPath));
            self::assertInstanceOf(\RuntimeException::class, $error);
            self::assertSame(\sprintf('Could not write "%s".', $badPath), $error->getMessage());
        }

        // Existing read-only file cannot be overwritten and survives intact.
        $readOnly = $this->tempFile('readonly.bin', 'keep-me');
        self::assertTrue(chmod($readOnly, 0444));

        try {
            clearstatcache(true, $readOnly);
            if (!is_writable($readOnly)) {
                $roError = self::thrown(static fn () => $localBinary->saveTo($readOnly));
                self::assertInstanceOf(\RuntimeException::class, $roError);
                self::assertSame(\sprintf('Could not write "%s".', $readOnly), $roError->getMessage());
                self::assertSame('keep-me', file_get_contents($readOnly));
            }
        } finally {
            chmod($readOnly, 0644);
        }

        // Cached body write failure uses the original file_put_contents() fallback without suppressing warnings.
        $cachedWarnings = [];
        $previousReporting = error_reporting(\E_ALL);
        set_error_handler(static function (int $severity, string $message) use (&$cachedWarnings): bool {
            if (0 !== (error_reporting() & $severity)) {
                $cachedWarnings[] = $message;
            }

            return true;
        });

        try {
            $cachedError = self::thrown(function () use ($localBinary): void {
                $localBinary->contents();
                $localBinary->saveTo($this->dir . '/missing-parent/cached.bin');
            });
        } finally {
            restore_error_handler();
            error_reporting($previousReporting);
        }
        self::assertInstanceOf(\RuntimeException::class, $cachedError);
        self::assertStringContainsString('Could not write', $cachedError->getMessage());
        self::assertNotEmpty($cachedWarnings);
    }

    public function testSaveToPreservesEmptyPathAndFallbackErrorBehavior(): void
    {
        // Cached body + empty path throws ValueError, matching base file_put_contents('', ...).
        $cachedBinary = BinaryContent::fromResponse(new RawResponse(new Response(200, [], Utils::streamFor('cached-bytes'))));
        self::assertSame('cached-bytes', $cachedBinary->contents());
        $cachedEmptyError = self::thrown(static fn () => $cachedBinary->saveTo(''));
        self::assertInstanceOf(\ValueError::class, $cachedEmptyError);

        // Uncached seekable stream + empty path also throws ValueError without caching the body.
        $seekableRaw = new RawResponse(new Response(200, [], Utils::streamFor('seekable-bytes')));
        $seekableEmptyError = self::thrown(static fn () => BinaryContent::fromResponse($seekableRaw)->saveTo(''));
        self::assertInstanceOf(\ValueError::class, $seekableEmptyError);
        self::assertFalse($seekableRaw->hasCachedBody());

        // Uncached seekable stream that throws during reading still surfaces its read error for an empty path.
        $failingSeekableRaw = new RawResponse(new Response(200, [], self::syntheticSeekableStream(256 * 1024, failAfterReads: 1)['stream']));
        $failingSeekableError = self::thrown(static fn () => BinaryContent::fromResponse($failingSeekableRaw)->saveTo(''));
        self::assertInstanceOf(\RuntimeException::class, $failingSeekableError);
        self::assertSame('mid-stream read failure', $failingSeekableError->getMessage());
        self::assertFalse($failingSeekableRaw->hasCachedBody());

        // Uncached non-seekable stream + empty path reads contents() first, then throws ValueError.
        $nonSeekableOkRaw = new RawResponse(new Response(200, [], self::nonSeekableStream(static fn (): string => 'non-seekable-bytes')));
        $nonSeekableEmptyError = self::thrown(static fn () => BinaryContent::fromResponse($nonSeekableOkRaw)->saveTo(''));
        self::assertInstanceOf(\ValueError::class, $nonSeekableEmptyError);
        self::assertTrue($nonSeekableOkRaw->hasCachedBody());

        // Uncached non-seekable stream that throws during reading is not bypassed for an empty path.
        $nonSeekableFailRaw = new RawResponse(new Response(200, [], self::nonSeekableStream(static function (): string {
            throw new \RuntimeException('non-seekable read failure');
        })));
        $nonSeekableFailError = self::thrown(static fn () => BinaryContent::fromResponse($nonSeekableFailRaw)->saveTo(''));
        self::assertInstanceOf(\RuntimeException::class, $nonSeekableFailError);
        self::assertSame('non-seekable read failure', $nonSeekableFailError->getMessage());
        self::assertFalse($nonSeekableFailRaw->hasCachedBody());

        // Warnings triggered during contents() evaluation on the fallback path are not suppressed by @.
        $warnings = [];
        $previousReporting = error_reporting(\E_ALL);
        set_error_handler(static function (int $severity, string $message) use (&$warnings): bool {
            if (0 !== (error_reporting() & $severity)) {
                $warnings[] = $message;
            }

            return true;
        });

        $warnTarget = $this->dir . '/non-seekable-warn.bin';
        $warnRaw = new RawResponse(new Response(200, [], self::nonSeekableStream(static function (): string {
            trigger_error('non-seekable stream warning', \E_USER_WARNING);

            return 'warned-bytes';
        })));

        try {
            BinaryContent::fromResponse($warnRaw)->saveTo($warnTarget);
        } finally {
            restore_error_handler();
            error_reporting($previousReporting);
        }
        self::assertSame(['non-seekable stream warning'], $warnings);
        self::assertSame('warned-bytes', file_get_contents($warnTarget));
        self::assertTrue($warnRaw->hasCachedBody());
    }

    public function testBinaryFileNameFromContentDisposition(): void
    {
        $this->support->http->queue(200, 'a', ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename*=UTF-8''r%C3%A9port%20final.csv"]);
        $this->support->http->queue(200, 'b', ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="../../etc/passwd"']);
        $this->support->http->queue(200, 'c', ['Content-Type' => 'text/csv']);
        $imports = $this->support->client()->sessions->imports;

        self::assertSame('réport final.csv', $imports->retrieveTemplate(['import_type' => 'sessions'])->filename());
        self::assertSame('passwd', $imports->retrieveTemplate()->filename(), 'no directory part');
        self::assertNull($imports->retrieveTemplate()->filename());

        self::assertSame('text/csv, application/json', $this->support->http->requests[0]->getHeaderLine('Accept'));
        self::assertSame(['import_type' => 'sessions'], Http::queryParams($this->support->http->requests[0]));
    }

    public function testBinaryOperationErrorStillRaisesTheMappedException(): void
    {
        $this->support->http->queueJson(404, ['detail' => 'Session not found.'], ['X-Request-Id' => 'req_404']);

        try {
            $this->support->client()->sessions->generatePdf('missing');
            self::fail('no exception');
        } catch (NotFoundException $e) {
            self::assertSame(['detail' => 'Session not found.'], $e->body);
            self::assertSame('req_404', $e->requestId);
            self::assertStringContainsString('Session not found.', $e->getMessage());
        }
    }

    public function testNoContentExposesTheRawResponse(): void
    {
        $this->support->http->queue(204, '', ['X-Request-Id' => 'req_204']);

        $raw = $this->support->client()->cases->delete('case-1')->rawResponse();

        self::assertNotNull($raw);
        self::assertSame(204, $raw->status);
        self::assertSame('req_204', $raw->requestId);
        self::assertSame('DELETE', $raw->method);
        self::assertSame('/v3/organization/org-7f3a/application/app-91c2/cases/case-1/', $raw->path);
        self::assertSame('', $raw->body());
        self::assertNull($raw->parsedBody());
        self::assertSame('DELETE', $this->support->http->lastRequest()->getMethod());
    }

    private static function textPart(string $name, string $value): string
    {
        return "--B\r\nContent-Disposition: form-data; name=\"{$name}\"\r\n\r\n{$value}\r\n";
    }

    /**
     * @param \Closure(): mixed $call
     */
    private static function thrown(\Closure $call): ?\Throwable
    {
        try {
            $call();
        } catch (\Throwable $e) {
            return $e;
        }

        return null;
    }

    private function tempFile(string $name, string $contents): string
    {
        $path = $this->dir . '/' . $name;
        self::assertNotFalse(file_put_contents($path, $contents));

        return $path;
    }

    private static function boundary(RequestInterface $request): string
    {
        self::assertSame(1, preg_match('#^multipart/form-data; boundary=(didit-[0-9a-f]{32})$#', $request->getHeaderLine('Content-Type'), $match));

        return $match[1];
    }

    /**
     * @return array{
     *     stream: StreamInterface,
     *     readLengths: \Closure(): list<int>,
     *     getContentsCalls: \Closure(): int,
     *     resetReads: \Closure(): void,
     * }
     */
    private static function syntheticSeekableStream(
        int $totalBytes,
        ?int $failAfterReads = null,
    ): array {
        $pattern = implode('', \array_map('chr', range(0, 255)));

        $stream = new class($totalBytes, $failAfterReads, $pattern) implements StreamInterface {
            private int $offset = 0;

            private int $reads = 0;

            /** @var list<int> */
            public array $readLengths = [];

            public int $getContentsCalls = 0;

            public function __construct(
                private readonly int $totalBytes,
                private readonly ?int $failAfterReads,
                private readonly string $pattern,
            ) {
            }

            public function __toString(): string
            {
                $this->rewind();

                return $this->getContents();
            }

            public function close(): void
            {
            }

            public function detach()
            {
                return null;
            }

            public function getSize(): int
            {
                return $this->totalBytes;
            }

            public function tell(): int
            {
                return $this->offset;
            }

            public function eof(): bool
            {
                return $this->offset >= $this->totalBytes;
            }

            public function isSeekable(): bool
            {
                return true;
            }

            public function seek(int $offset, int $whence = \SEEK_SET): void
            {
                $target = match ($whence) {
                    \SEEK_CUR => $this->offset + $offset,
                    \SEEK_END => $this->totalBytes + $offset,
                    default => $offset,
                };
                if ($target < 0 || $target > $this->totalBytes) {
                    throw new \RuntimeException('Seek out of bounds.');
                }
                $this->offset = $target;
            }

            public function rewind(): void
            {
                $this->offset = 0;
                $this->reads = 0;
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                throw new \RuntimeException('Stream is not writable.');
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                $this->readLengths[] = $length;
                if (null !== $this->failAfterReads && $this->reads >= $this->failAfterReads) {
                    throw new \RuntimeException('mid-stream read failure');
                }
                ++$this->reads;
                $remaining = $this->totalBytes - $this->offset;
                if ($remaining <= 0 || $length <= 0) {
                    return '';
                }
                $take = min($length, $remaining);
                $chunk = self::slicePattern($this->pattern, $this->offset, $take);
                $this->offset += $take;

                return $chunk;
            }

            public function getContents(): string
            {
                ++$this->getContentsCalls;
                $out = '';
                while (!$this->eof()) {
                    $out .= $this->read(65536);
                }

                return $out;
            }

            public function getMetadata(?string $key = null)
            {
                return null === $key ? [] : null;
            }

            private static function slicePattern(string $pattern, int $offset, int $length): string
            {
                $patternLen = \strlen($pattern);
                $start = $offset % $patternLen;
                $repeats = intdiv($start + $length + $patternLen - 1, $patternLen);

                return substr(str_repeat($pattern, $repeats), $start, $length);
            }
        };

        return [
            'stream' => $stream,
            'readLengths' => static fn (): array => $stream->readLengths,
            'getContentsCalls' => static fn (): int => $stream->getContentsCalls,
            'resetReads' => static function () use ($stream): void {
                $stream->readLengths = [];
            },
        ];
    }

    private static function syntheticStreamHash(int $totalBytes): string
    {
        $pattern = implode('', \array_map('chr', range(0, 255)));
        $block = str_repeat($pattern, 256); // 64 KiB
        $ctx = hash_init('sha256');
        $remaining = $totalBytes;
        while ($remaining > 0) {
            $take = min(65536, $remaining);
            hash_update($ctx, 65536 === $take ? $block : substr($block, 0, $take));
            $remaining -= $take;
        }

        return hash_final($ctx);
    }

    /**
     * @param \Closure(): string $onGetContents
     */
    private static function nonSeekableStream(\Closure $onGetContents): StreamInterface
    {
        return new class($onGetContents) implements StreamInterface {
            private bool $eof = false;

            /** @param \Closure(): string $onGetContents */
            public function __construct(private readonly \Closure $onGetContents)
            {
            }

            public function __toString(): string
            {
                return $this->getContents();
            }

            public function close(): void
            {
            }

            public function detach()
            {
                return null;
            }

            public function getSize(): ?int
            {
                return null;
            }

            public function tell(): int
            {
                return 0;
            }

            public function eof(): bool
            {
                return $this->eof;
            }

            public function isSeekable(): bool
            {
                return false;
            }

            public function seek(int $offset, int $whence = \SEEK_SET): void
            {
                throw new \RuntimeException('Stream is not seekable.');
            }

            public function rewind(): void
            {
                throw new \RuntimeException('Stream is not seekable.');
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                throw new \RuntimeException('Stream is not writable.');
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                return $this->getContents();
            }

            public function getContents(): string
            {
                $this->eof = true;

                return ($this->onGetContents)();
            }

            public function getMetadata(?string $key = null)
            {
                return null === $key ? [] : null;
            }
        };
    }

    private static function fileUri(string $path, string $scheme = 'file', string $host = ''): string
    {
        $normalized = str_replace('\\', '/', $path);

        return $scheme . '://' . $host . '/' . ltrim($normalized, '/');
    }

    private static function removeTree(string $dir): void
    {
        $entries = scandir($dir);
        if (false !== $entries) {
            foreach ($entries as $entry) {
                if ('.' === $entry || '..' === $entry) {
                    continue;
                }
                $path = $dir . \DIRECTORY_SEPARATOR . $entry;
                if (!is_link($path) && is_dir($path)) {
                    self::removeTree($path);
                } else {
                    unlink($path);
                }
            }
        }
        rmdir($dir);
    }
}
