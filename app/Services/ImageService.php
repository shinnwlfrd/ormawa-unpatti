<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function handleLogoUpload(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.webp';
        $directory = 'logos';

        // Ensure directory exists
        Storage::disk('public')->makeDirectory($directory);

        // For WebP conversion, use GD extension
        $image = $this->createImageFromUpload($file);

        if ($image) {
            $tempPath = sys_get_temp_dir() . '/' . $filename;

            // Resize if larger than 500x500
            $width = imagesx($image);
            $height = imagesy($image);
            $maxSize = 500;

            if ($width > $maxSize || $height > $maxSize) {
                $ratio = min($maxSize / $width, $maxSize / $height);
                $newWidth = (int) round($width * $ratio);
                $newHeight = (int) round($height * $ratio);

                $resized = imagecreatetruecolor($newWidth, $newHeight);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $resized;
            }

            // Convert to WebP
            imagewebp($image, $tempPath, 90);
            imagedestroy($image);

            // Store the file
            Storage::disk('public')->put(
                $directory . '/' . $filename,
                file_get_contents($tempPath)
            );

            unlink($tempPath);
        } else {
            // Fallback: store as-is if GD fails
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs($directory, $filename, 'public');
        }

        return $directory . '/' . $filename;
    }

    protected function createImageFromUpload(UploadedFile $file)
    {
        $mime = $file->getMimeType();
        $path = $file->getPathname();

        return match ($mime) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($path),
            'image/png' => imagecreatefrompng($path),
            'image/gif' => imagecreatefromgif($path),
            'image/webp' => imagecreatefromwebp($path),
            default => null,
        };
    }

    public function deleteOldLogo(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function getInitials(string $name): string
    {
        $words = explode(' ', $name);
        $initials = strtoupper(substr($words[0], 0, 1));
        if (isset($words[1])) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }
        return $initials;
    }
}
