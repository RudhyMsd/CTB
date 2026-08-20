<?php

namespace App\Http\Controllers\Concerns;

use App\Support\Media;
use Illuminate\Http\Request;

trait UploadsMedia
{
    /**
     * Store a newly uploaded file or remove an existing one.
     *
     * Supports an optional "<field>_remove" boolean in the request to
     * clear the stored value and delete the underlying file.
     */
    protected function handleMedia(Request $request, string $field, string $dir, ?string $current): ?string
    {
        if ($request->hasFile($field)) {
            $path = $request->file($field)->store($dir, 'public');

            if ($path === false) {
                return $current;
            }

            Media::delete($current);

            return $path;
        }

        if ($request->boolean('remove_'.$field)) {
            Media::delete($current);

            return null;
        }

        return $current;
    }
}