<?php

declare(strict_types=1);

namespace Didit\Core;

use Psr\Http\Message\StreamInterface;

/**
 * A binary response (PDF report, CSV export, image), never parsed as JSON.
 */
final class BinaryContent
{
    private const SAVE_CHUNK_SIZE = 65536;

    public function __construct(
        private readonly RawResponse $rawResponse,
    ) {
    }

    /**
     * @internal
     */
    public static function fromResponse(RawResponse $response): self
    {
        return new self($response);
    }

    /**
     * The bytes.
     */
    public function contents(): string
    {
        return $this->rawResponse->body();
    }

    /**
     * The body as a PSR-7 stream, rewound to the start.
     */
    public function stream(): StreamInterface
    {
        $stream = $this->rawResponse->psrResponse->getBody();
        if ($stream->isSeekable()) {
            $stream->rewind();
        }

        return $stream;
    }

    /**
     * The `Content-Type` header, for example `application/pdf`.
     */
    public function contentType(): ?string
    {
        return $this->rawResponse->header('content-type');
    }

    /**
     * The file name from `Content-Disposition`, when the API sends one.
     */
    public function filename(): ?string
    {
        $disposition = $this->rawResponse->header('content-disposition');
        if (null === $disposition) {
            return null;
        }
        if (1 === preg_match("/filename\\*=UTF-8''([^;]+)/i", $disposition, $match)) {
            return basename(rawurldecode(trim($match[1])));
        }
        if (1 === preg_match('/filename="?([^";]+)"?/i', $disposition, $match)) {
            return basename(trim($match[1]));
        }

        return null;
    }

    /**
     * Writes the bytes to a file.
     */
    public function saveTo(string $path): void
    {
        if (!$this->rawResponse->hasCachedBody()) {
            $stream = $this->rawResponse->psrResponse->getBody();
            if ($stream->isSeekable()) {
                self::saveStreamTo($stream, $path);

                return;
            }
        }

        if (false === @file_put_contents($path, $this->contents())) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }
    }

    public function rawResponse(): RawResponse
    {
        return $this->rawResponse;
    }

    private static function saveStreamTo(StreamInterface $stream, string $path): void
    {
        if ('' === $path) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }

        if (1 === preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\//', $path)) {
            self::saveStreamDirect($stream, $path);

            return;
        }

        clearstatcache(true, $path);

        if (is_dir($path) || (file_exists($path) && !is_writable($path))) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }

        if (file_exists($path) && !is_file($path)) {
            self::saveStreamDirect($stream, $path);

            return;
        }

        [$stagingPath, $handle] = self::openStagingFile($path);
        $closed = false;
        $committed = false;

        try {
            self::copyStreamToHandle($stream, $handle, $path);
            $closed = true;
            if (false === @fclose($handle)) {
                throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
            }

            if (is_file($path)) {
                $perms = @fileperms($path);
                if (false !== $perms) {
                    @chmod($stagingPath, $perms & 0777);
                }
            }

            if (false === @rename($stagingPath, $path)) {
                throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
            }
            $committed = true;
        } finally {
            if (!$closed) {
                @fclose($handle);
            }
            if (!$committed) {
                @unlink($stagingPath);
            }
        }
    }

    private static function saveStreamDirect(StreamInterface $stream, string $path): void
    {
        $handle = @fopen($path, 'wb');
        if (false === $handle) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }

        $closed = false;

        try {
            self::copyStreamToHandle($stream, $handle, $path);
            $closed = true;
            if (false === @fclose($handle)) {
                throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
            }
        } finally {
            if (!$closed) {
                @fclose($handle);
            }
        }
    }

    /**
     * @return array{string, resource}
     */
    private static function openStagingFile(string $path): array
    {
        $directory = \dirname($path);
        $separator = str_ends_with($directory, '/') || str_ends_with($directory, '\\') ? '' : \DIRECTORY_SEPARATOR;
        $prefix = $directory . $separator . '.didit-download-';

        for ($attempt = 0; $attempt < 8; ++$attempt) {
            $candidate = $prefix . bin2hex(random_bytes(8)) . '.tmp';
            $handle = @fopen($candidate, 'xb');
            if (false !== $handle) {
                return [$candidate, $handle];
            }
            if (!file_exists($candidate)) {
                break;
            }
        }

        throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
    }

    /**
     * @param resource $handle
     */
    private static function copyStreamToHandle(StreamInterface $stream, mixed $handle, string $path): void
    {
        $stream->rewind();

        while (!$stream->eof()) {
            $chunk = $stream->read(self::SAVE_CHUNK_SIZE);
            if ('' === $chunk) {
                break;
            }

            $length = \strlen($chunk);
            $offset = 0;
            while ($offset < $length) {
                $slice = 0 === $offset ? $chunk : substr($chunk, $offset);
                $written = @fwrite($handle, $slice);
                if (false === $written || 0 === $written) {
                    throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
                }
                $offset += $written;
            }
        }
    }
}
