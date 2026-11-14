<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

/**
 * Upload & olah gambar untuk artikel/pengumuman.
 * Gambar dikecilkan otomatis agar tidak membebani hosting.
 */
trait UploadsImage
{
    /** Folder penyimpanan relatif di disk 'public' */
    protected static function uploadFolder(): string
    {
        return 'uploads';
    }

    /** Lebar maksimal gambar yang disimpan */
    protected static function uploadMaxWidth(): int
    {
        return 1600;
    }

    /**
     * Simpan file gambar, kembalikan path relatif (mis. uploads/artikel-abc123.jpg)
     * atau null bila tidak ada file.
     */
    public static function storeImage(?UploadedFile $file, string $prefix = 'img', ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $name = $prefix . '-' . Str::random(12) . '.' . strtolower($file->getClientOriginalExtension());
        $dir  = static::uploadFolder();
        $path = $dir . '/' . $name;

        // Pakai GD (selalu ada di XAMPP) untuk resize
        $saved = static::saveResized($file, $path);

        if (! $saved) {
            // fallback: simpan apa adanya
            $path = $file->store($dir, 'public');
        }

        // hapus gambar lama
        if ($oldPath && $oldPath !== $path && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }

    /** Resize dengan GD bila tersedia */
    protected static function saveResized(UploadedFile $file, string $path): bool
    {
        if (! function_exists('imagecreatetruecolor')) {
            return false;
        }

        $info = @getimagesize($file->getRealPath());
        if (! $info) {
            return false;
        }

        [$w, $h, $type] = $info;

        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG  => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file->getRealPath()) : null,
            default        => null,
        };

        if (! $src) {
            return false;
        }

        $maxW = static::uploadMaxWidth();

        if ($w > $maxW) {
            $nw = $maxW;
            $nh = (int) round($h * ($maxW / $w));
            $dst = imagecreatetruecolor($nw, $nh);

            // jaga transparansi PNG/WebP
            if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $nw, $nh, $transparent);
            }

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($src);
        } else {
            $dst = $src;
        }

        $full = Storage::disk('public')->path($path);
        Storage::disk('public')->makeDirectory(dirname($path));

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $ok = match ($ext) {
            'jpg', 'jpeg' => imagejpeg($dst, $full, 86),
            'png'         => imagepng($dst, $full, 8),
            'webp'        => function_exists('imagewebp') ? imagewebp($dst, $full, 86) : false,
            default       => false,
        };

        if (! $ok) {
            // ekstensi tak didukung -> paksa JPEG
            $path = preg_replace('/\.\w+$/', '.jpg', $path);
            $full = Storage::disk('public')->path($path);
            $ok = imagejpeg($dst, $full, 86);
        }

        imagedestroy($dst);

        return (bool) $ok;
    }

    /** Hapus gambar */
    public static function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /** URL publik gambar */
    public static function imageUrl(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}
