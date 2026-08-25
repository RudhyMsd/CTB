<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    /**
     * Resolve a stored path or legacy full URL into a public URL.
     */
    public static function url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            if (preg_match('#drive\.google\.com/uc\?id=([-\w]+)#', $path, $m)) {
                return 'https://drive.google.com/thumbnail?id='.$m[1].'&sz=w1200';
            }

            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Delete a stored file (no-op for legacy external URLs).
     */
    public static function delete(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://', '//'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}