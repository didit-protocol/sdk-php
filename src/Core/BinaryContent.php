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

    private const MAX_SYMLINK_DEPTH = 40;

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

        $target = self::resolveLocalTarget($path);
        if (null === $target) {
            self::saveStreamDirect($stream, $path);

            return;
        }

        [$wrapperPrefix, $localPath] = $target;
        if ('' === $localPath) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }

        $localPath = self::resolveSymlinkTarget($localPath, $path);
        clearstatcache(true, $localPath);

        if (is_dir($localPath) || (file_exists($localPath) && !is_writable($localPath))) {
            throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
        }

        if (file_exists($localPath) && !is_file($localPath)) {
            self::saveStreamDirect($stream, $path);

            return;
        }

        $existingPerms = is_file($localPath) ? @fileperms($localPath) : false;
        [$stagingPath, $handle] = self::openStagingFile($localPath, $path);
        $closed = false;
        $committed = false;

        try {
            if ('' !== $wrapperPrefix) {
                if (false !== $existingPerms) {
                    @chmod($stagingPath, ($existingPerms & 0777) | 0200);
                }
                $closed = true;
                @fclose($handle);
                $wrappedHandle = @fopen($wrapperPrefix . $stagingPath, 'w');
                if (false === $wrappedHandle) {
                    throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
                }
                $handle = $wrappedHandle;
                $closed = false;
            }

            if (false !== $existingPerms) {
                @chmod($stagingPath, $existingPerms & 0777);
            }

            self::copyStreamToHandle($stream, $handle, $path);
            $closed = true;
            if (false === @fclose($handle)) {
                throw new \RuntimeException(\sprintf('Could not write "%s".', $path));
            }

            if (false === @rename($stagingPath, $localPath)) {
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

    /**
     * Resolves a plain path or a local filesystem URI/wrapper (`file://`,
     * `php://filter/.../resource=`, `compress.zlib://`, `compress.bzip2://`)
     * into its wrapper prefix and local filesystem path, or null for non-local
     * stream wrappers.
     *
     * @return array{string, string}|null
     */
    private static function resolveLocalTarget(string $path): ?array
    {
        $prefix = '';
        $current = $path;

        while (true) {
            if (1 === preg_match('/^((?i:php:\/\/filter\/)(?:.*?\/)?resource=)(.*)$/s', $current, $match)) {
                $prefix .= $match[1];
                $current = $match[2];
                continue;
            }

            if (1 === preg_match('/^(compress\.(?:zlib|bzip2):\/\/)(.*)$/is', $current, $match)) {
                $prefix .= $match[1];
                $current = $match[2];
                continue;
            }

            if (1 === preg_match('/^file:\/\/(.*)$/is', $current, $match)) {
                $local = self::resolveFileSchemePath($match[1]);
                if (null === $local) {
                    return null;
                }

                return [$prefix, $local];
            }

            if (1 === preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:\/\//', $current)) {
                return null;
            }

            return [$prefix, $current];
        }
    }

    private static function resolveFileSchemePath(string $rest): ?string
    {
        if (1 === preg_match('/^localhost(\/.*)$/is', $rest, $match)) {
            $rest = $match[1];
        }

        if ('\\' === \DIRECTORY_SEPARATOR) {
            if (1 === preg_match('/^\/([a-zA-Z]:[\/\\\\].*)$/s', $rest, $match)) {
                return $match[1];
            }
            if (1 === preg_match('/^[a-zA-Z]:[\/\\\\]/', $rest) || str_starts_with($rest, '/')) {
                return $rest;
            }

            return null;
        }

        return str_starts_with($rest, '/') ? $rest : null;
    }

    private static function resolveSymlinkTarget(string $localPath, string $displayPath): string
    {
        $current = $localPath;

        for ($depth = 0; $depth < self::MAX_SYMLINK_DEPTH; ++$depth) {
            clearstatcache(true, $current);
            if (!is_link($current)) {
                return $current;
            }

            $resolved = realpath($current);
            if (false !== $resolved) {
                return $resolved;
            }

            $linkTarget = @readlink($current);
            if (false === $linkTarget) {
                throw new \RuntimeException(\sprintf('Could not write "%s".', $displayPath));
            }

            if (self::isAbsolutePath($linkTarget)) {
                $current = $linkTarget;
            } else {
                $parent = \dirname($current);
                $realParent = realpath($parent);
                $base = false !== $realParent ? $realParent : $parent;
                $separator = str_ends_with($base, '/') || str_ends_with($base, '\\') ? '' : \DIRECTORY_SEPARATOR;
                $current = $base . $separator . $linkTarget;
            }
        }

        throw new \RuntimeException(\sprintf('Could not write "%s".', $displayPath));
    }

    private static function isAbsolutePath(string $path): bool
    {
        if (str_starts_with($path, '/')) {
            return true;
        }

        return '\\' === \DIRECTORY_SEPARATOR
            && (str_starts_with($path, '\\') || 1 === preg_match('/^[a-zA-Z]:[\/\\\\]/', $path));
    }

    private static function saveStreamDirect(StreamInterface $stream, string $path): void
    {
        $handle = @fopen($path, 'w');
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
    private static function openStagingFile(string $localPath, string $displayPath): array
    {
        $directory = \dirname($localPath);
        $separator = str_ends_with($directory, '/') || str_ends_with($directory, '\\') ? '' : \DIRECTORY_SEPARATOR;
        $prefix = $directory . $separator . '.didit-download-';

        for ($attempt = 0; $attempt < 8; ++$attempt) {
            $candidate = $prefix . bin2hex(random_bytes(8)) . '.tmp';
            $handle = @fopen($candidate, 'x');
            if (false !== $handle) {
                return [$candidate, $handle];
            }
            if (!file_exists($candidate)) {
                break;
            }
        }

        throw new \RuntimeException(\sprintf('Could not write "%s".', $displayPath));
    }

    /**
     * @param resource $handle
     */
    private static function copyStreamToHandle(StreamInterface $stream, mixed $handle, string $path): void
    {
        $stream->rewind();

        $expectEof = false;
        while (!$stream->eof()) {
            if ($expectEof) {
                throw new \RuntimeException(\sprintf('Could not read response stream while writing "%s".', $path));
            }

            $chunk = $stream->read(self::SAVE_CHUNK_SIZE);
            if ('' === $chunk) {
                $expectEof = true;
                continue;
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
