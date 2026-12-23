<?php

namespace App\Services\AI;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class VisualGiftImage
{
    public function encode(UploadedFile $image): array
    {
        $mime = $image->getMimeType();
        $bytes = $image->get();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            || ! is_string($bytes) || strlen($bytes) > 5 * 1024 * 1024) {
            throw ValidationException::withMessages(['image' => __('Choose a JPEG, PNG or WebP image up to 5 MB.')]);
        }

        $dimensions = @getimagesizefromstring($bytes);
        if ($dimensions === false || ($dimensions['mime'] ?? null) !== $mime
            || $dimensions[0] < 1 || $dimensions[1] < 1
            || $dimensions[0] > 4096 || $dimensions[1] > 4096) {
            throw ValidationException::withMessages(['image' => __('Choose a JPEG, PNG or WebP image up to 5 MB.')]);
        }

        return ['mimeType' => $mime, 'data' => base64_encode($bytes)];
    }
}
