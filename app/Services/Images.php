<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Re-encodes uploads to WebP at several widths, which also strips anything hidden in the file. */
class Images
{
    public const WIDTHS = [480, 960, 1600];

    /** Returns the public base path, e.g. "storage/media/ab12cd" (add "-960.webp"). */
    public function store(UploadedFile $file): string
    {
        $source = imagecreatefromstring($file->getContent());
        abort_if($source === false, 422, 'That file could not be read as an image.');
        imagepalettetotruecolor($source);

        $name = 'media/'.Str::lower(Str::random(16));
        Storage::disk('public')->makeDirectory('media');
        foreach (self::WIDTHS as $width) {
            $scaled = imagesx($source) > $width ? imagescale($source, $width) : $source;
            imagealphablending($scaled, false);
            imagesavealpha($scaled, true);
            imagewebp($scaled, Storage::disk('public')->path("{$name}-{$width}.webp"), 78);
        }

        return 'storage/'.$name;
    }

    public function delete(string $base): void
    {
        $name = Str::after($base, 'storage/');
        foreach (self::WIDTHS as $width) {
            Storage::disk('public')->delete("{$name}-{$width}.webp");
        }
    }
}
