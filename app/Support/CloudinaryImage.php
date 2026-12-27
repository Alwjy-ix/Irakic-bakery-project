<?php

namespace App\Support;

use Illuminate\Support\Str;

class CloudinaryImage
{
    public static function isCloudinary(string $value): bool
    {
        return Str::startsWith($value, 'cloudinary://');
    }

    public static function url(string $value): ?string
    {
        if (! self::isCloudinary($value)) {
            return null;
        }

        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $payload = substr($value, strlen('cloudinary://'));
        $separator = strrpos($payload, '|');

        if (! $cloudName || $separator === false) {
            return null;
        }

        $publicId = rawurldecode(substr($payload, 0, $separator));
        $format = substr($payload, $separator + 1);

        return "https://res.cloudinary.com/{$cloudName}/image/upload/{$publicId}.{$format}";
    }

    public static function publicId(string $value): ?string
    {
        if (! self::isCloudinary($value)) {
            return null;
        }

        $payload = substr($value, strlen('cloudinary://'));
        $separator = strrpos($payload, '|');

        return $separator === false ? null : rawurldecode(substr($payload, 0, $separator));
    }
}
