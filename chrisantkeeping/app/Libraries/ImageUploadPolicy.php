<?php

namespace App\Libraries;

final class ImageUploadPolicy
{
    public static function allows(string $extension, string $mime, int $bytes, int $width, int $height): bool
    {
        $types = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif',
        ];
        return isset($types[strtolower($extension)])
            && $types[strtolower($extension)] === strtolower($mime)
            && $bytes > 0 && $bytes <= 8 * 1024 * 1024
            && $width > 0 && $height > 0 && $width <= 4000 && $height <= 4000;
    }
}
