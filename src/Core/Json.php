<?php

declare(strict_types=1);

namespace Didit\Core;

use Didit\File;
use Psr\Http\Message\StreamInterface;

/**
 * JSON encoding of request bodies.
 *
 * @internal
 */
final class Json
{
    private function __construct()
    {
    }

    /**
     * @param mixed $hint where the value holds JSON objects (see {@see Operation::$jsonHints})
     *
     * @throws \InvalidArgumentException when the value cannot be encoded (NAN, INF, invalid UTF-8)
     */
    public static function encode(mixed $value, mixed $hint = null): string
    {
        try {
            return json_encode(
                self::prepare($value, $hint),
                \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_PRESERVE_ZERO_FRACTION,
            );
        } catch (\JsonException $e) {
            throw new \InvalidArgumentException('The request body cannot be encoded as JSON: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Converts date-times to ISO 8601 strings and empty arrays in object
     * positions to `{}`, recursively.
     */
    public static function prepare(mixed $value, mixed $hint = null): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format(\DateTimeInterface::ATOM);
        }
        if ($value instanceof File || $value instanceof StreamInterface || \is_resource($value)) {
            throw new \InvalidArgumentException('Files can only be sent in multipart requests; this operation takes JSON.');
        }
        if (!\is_array($value)) {
            return $value;
        }
        $kind = \is_array($hint) ? ($hint[0] ?? null) : null;
        if ([] === $value) {
            return 'o' === $kind || 'm' === $kind ? new \stdClass() : $value;
        }
        $children = \is_array($hint) ? ($hint[1] ?? null) : null;
        $objectHints = 'o' === $kind && \is_array($children) ? $children : null;
        $sharedHint = 'l' === $kind || 'm' === $kind ? $children : null;
        $out = null;
        foreach ($value as $key => $item) {
            if (null === $item || \is_scalar($item)) {
                if (null !== $out) {
                    $out[$key] = $item;
                }
                continue;
            }
            $childHint = null !== $objectHints ? ($objectHints[$key] ?? null) : $sharedHint;
            $prepared = self::prepare($item, $childHint);
            if ($prepared !== $item) {
                if (null === $out) {
                    $out = [];
                    foreach ($value as $prevKey => $prevItem) {
                        if ($prevKey === $key) {
                            break;
                        }
                        $out[$prevKey] = $prevItem;
                    }
                }
                $out[$key] = $prepared;
            } elseif (null !== $out) {
                $out[$key] = $item;
            }
        }

        return $out ?? $value;
    }
}
