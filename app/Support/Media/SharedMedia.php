<?php

namespace App\Support\Media;

use Illuminate\Support\Facades\Storage;

final class SharedMedia
{
    /**
     * Git-tracked demo photos live under public/images/.
     * Admin uploads continue to use the public storage disk.
     */
    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (self::isShared($path)) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    public static function isShared(?string $path): bool
    {
        return is_string($path) && str_starts_with($path, 'images/');
    }

    public static function deleteStoredFile(?string $path): void
    {
        if (! filled($path) || self::isShared($path)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
