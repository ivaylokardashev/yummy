<?php

namespace Tests\Feature\Services;

use App\Services\RecipeImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeImageServiceTest extends TestCase
{
    public function test_store_writes_the_image_to_the_public_disk_and_returns_its_relative_path(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('pancakes.jpg', 800, 600);

        $path = (new RecipeImageService)->store($image);

        $this->assertMatchesRegularExpression('#^recipes/[^/]+\.jpg$#', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_replace_stores_the_new_image_and_removes_the_previous_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('recipes/old-image.jpg', 'old contents');
        $image = UploadedFile::fake()->image('new-image.webp', 800, 600);

        $path = (new RecipeImageService)->replace('recipes/old-image.jpg', $image);

        $this->assertNotSame('recipes/old-image.jpg', $path);
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertMissing('recipes/old-image.jpg');
    }

    public function test_replace_keeps_the_current_image_when_it_is_null(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('new-image.png', 800, 600);

        $path = (new RecipeImageService)->replace(null, $image);

        Storage::disk('public')->assertExists($path);
    }

    public function test_delete_removes_the_stored_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('recipes/stale-image.jpg', 'stale contents');

        (new RecipeImageService)->delete('recipes/stale-image.jpg');

        Storage::disk('public')->assertMissing('recipes/stale-image.jpg');
    }

    public function test_delete_does_nothing_when_there_is_no_image(): void
    {
        Storage::fake('public');

        (new RecipeImageService)->delete(null);

        $this->addToAssertionCount(1);
    }
}
