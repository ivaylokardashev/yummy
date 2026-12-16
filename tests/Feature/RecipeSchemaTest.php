<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RecipeSchemaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipes_table_has_the_expected_columns_in_order(): void
    {
        $this->assertTrue(Schema::hasTable('recipes'));

        $this->assertSame(
            ['id', 'title', 'category', 'prep_time', 'difficulty', 'instructions', 'image', 'created_at', 'updated_at', 'user_id'],
            array_column(Schema::getColumns('recipes'), 'name')
        );
    }

    public function test_image_column_is_nullable(): void
    {
        $imageColumn = collect(Schema::getColumns('recipes'))->firstWhere('name', 'image');

        $this->assertNotNull($imageColumn);
        $this->assertTrue((bool) $imageColumn['nullable']);
    }
}
