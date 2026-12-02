<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RecipeImageService
{
    /**
     * The disk and directory where recipe images are stored.
     */
    private const DISK = 'public';

    private const DIRECTORY = 'recipes';

    /**
     * Store an uploaded recipe image and return its path relative to the public disk.
     */
    public function store(UploadedFile $image): string
    {
        return $image->store(self::DIRECTORY, self::DISK);
    }

    /**
     * Store a replacement image and remove the previous one once the upload succeeded.
     */
    public function replace(?string $currentImage, UploadedFile $image): string
    {
        $newImage = $this->store($image);

        $this->delete($currentImage);

        return $newImage;
    }

    /**
     * Remove a stored recipe image from the public disk.
     */
    public function delete(?string $image): void
    {
        if ($image === null) {
            return;
        }

        Storage::disk(self::DISK)->delete($image);
    }
}
