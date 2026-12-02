<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_redirects_the_root_url_to_the_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('recipes.index'));
    }
}
