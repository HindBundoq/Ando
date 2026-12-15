<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStore
{
    // Saves the new upload and deletes the file it replaces, so no orphans are left behind.
    public static function replace(?UploadedFile $file, ?string $oldPath, string $folder, string $disk = 'public'): ?string
    {
        if ($file === null) {
            return $oldPath;
        }

        $path = $file->store($folder, $disk);

        if ($oldPath && ! str_starts_with($oldPath, 'demo/')) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $path;
    }

    public static function url(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        return str_starts_with($path, 'demo/') ? asset('images/'.$path) : Storage::disk('public')->url($path);
    }
}
