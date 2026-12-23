<?php
namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WallpaperImage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $info = @getimagesize($file->getRealPath());
        // Bound decoding memory before allocating a bitmap.
        if (!$info || $info[0] * $info[1] > 40000000) {
            throw ValidationException::withMessages(['wallpaper' => 'Please select an image of up to 40 megapixels.']);
        }
        $name = (string) Str::uuid();
        if (!extension_loaded('gd') || !function_exists('imagewebp')) {
            $name .= '.'.$file->extension();
            $file->move($directory, $name);
            return 'uploads/wallpapers/'.$name;
        }
        $image = match ($file->getMimeType()) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png' => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => @imagecreatefromwebp($file->getRealPath()),
            default => false,
        };
        if (!$image) throw ValidationException::withMessages(['wallpaper' => 'Please select a valid JPG, PNG or WebP image.']);
        try {
            if ($file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')) {
                $orientation = (@exif_read_data($file->getRealPath()) ?: [])['Orientation'] ?? 1;
                if (in_array($orientation, [2,4,5,7], true)) imageflip($image, IMG_FLIP_HORIZONTAL);
                $angle = match ($orientation) {3,4 => 180,5,6 => -90,7,8 => 90,default => 0};
                if ($angle) { $rotated = imagerotate($image, $angle, 0); imagedestroy($image); $image = $rotated; }
            }
            $ratio = min(1, 4096 / max(imagesx($image), imagesy($image)));
            if ($ratio < 1) {
                $resized = imagescale($image, max(1, (int) round(imagesx($image)*$ratio)), max(1, (int) round(imagesy($image)*$ratio)), IMG_BICUBIC_FIXED);
                imagedestroy($image); $image = $resized;
            }
            imagealphablending($image, false); imagesavealpha($image, true);
            $name .= '.webp';
            if (!imagewebp($image, $directory.DIRECTORY_SEPARATOR.$name, 88)) {
                @unlink($directory.DIRECTORY_SEPARATOR.$name);
                throw new \RuntimeException('Unable to optimize wallpaper.');
            }
        } finally { imagedestroy($image); }
        return 'uploads/wallpapers/'.$name;
    }
}
