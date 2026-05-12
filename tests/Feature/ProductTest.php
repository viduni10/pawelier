<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;



namespace Tests\Feature;

use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_products_page_loads()
    {
        $response = $this->get('/wear');

        $response->assertStatus(200);
    }
}