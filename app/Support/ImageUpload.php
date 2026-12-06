<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUpload
{
    /** Simpan gambar ke public/uploads/{folder} dan kembalikan path relatifnya. */
    public static function store(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = Str::uuid() . '.' . $file->extension();
        $file->move($dir, $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    /** Hapus file hasil upload (gambar bawaan di assets/images tidak disentuh). */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);

            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
