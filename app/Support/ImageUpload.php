<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageUpload
{
    public static function storeOptimized(UploadedFile $file, string $directory, int $maxDimension = 1920, int $quality = 82): string
    {
        $image = self::createImage($file);
        [$width, $height] = getimagesize($file->getRealPath());

        $ratio = min(1, $maxDimension / max($width, $height));
        $targetWidth = max(1, (int) round($width * $ratio));
        $targetHeight = max(1, (int) round($height * $ratio));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        imagedestroy($image);

        $path = trim($directory, '/') . '/' . Str::random(40) . '.webp';
        $absolutePath = storage_path('app/public/' . $path);

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        if (! imagewebp($canvas, $absolutePath, $quality)) {
            imagedestroy($canvas);
            throw new RuntimeException('Gagal mengoptimasi gambar.');
        }

        imagedestroy($canvas);

        return $path;
    }

    private static function createImage(UploadedFile $file)
    {
        return match ($file->getMimeType()) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => throw new RuntimeException('Format gambar tidak didukung.'),
        };
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
