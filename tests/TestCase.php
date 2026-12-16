<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create an upload from a real sample image in tests/fixtures/images.
     *
     * Used instead of UploadedFile::fake()->image() for JPEG and WebP, because generating those
     * formats needs GD with JPEG/WebP support, which not every PHP build has. The sample is
     * chosen by the file name's extension (jpg or webp).
     */
    protected function sampleImage(string $fileName): File
    {
        $extension = pathinfo($fileName, PATHINFO_EXTENSION) === 'webp' ? 'webp' : 'jpg';

        return UploadedFile::fake()->createWithContent(
            $fileName,
            file_get_contents(base_path("tests/fixtures/images/sample.{$extension}")),
        );
    }
}
