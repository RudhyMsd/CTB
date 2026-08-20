<?php

use App\Support\Media;

if (! function_exists('media_url')) {
    /**
     * Resolve a stored path or legacy URL to a public URL.
     */
    function media_url(?string $path): ?string
    {
        return Media::url($path);
    }
}

if (! function_exists('media_delete')) {
    /**
     * Remove a stored file (no-op for external URLs).
     */
    function media_delete(?string $path): void
    {
        Media::delete($path);
    }
}