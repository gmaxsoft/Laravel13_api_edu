<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class OpenApiDocsTest extends TestCase
{
    public function test_openapi_json_lists_product_operations(): void
    {
        $response = $this->get('/openapi.json');

        $response->assertOk();

        $json = $response->json();
        $this->assertSame('3.1.0', $json['openapi'] ?? null);
        $this->assertArrayHasKey('/api/v1/products', $json['paths'] ?? []);
        $this->assertArrayHasKey('get', $json['paths']['/api/v1/products']);
        $this->assertArrayHasKey('post', $json['paths']['/api/v1/products']);
        $this->assertArrayHasKey('/api/v1/products/{product}', $json['paths'] ?? []);
        $this->assertArrayHasKey('get', $json['paths']['/api/v1/products/{product}']);
        $this->assertArrayHasKey('put', $json['paths']['/api/v1/products/{product}']);
        $this->assertArrayHasKey('delete', $json['paths']['/api/v1/products/{product}']);
    }

    public function test_swagger_ui_page_is_served(): void
    {
        $this->get('/swagger/')
            ->assertOk()
            ->assertSee('swagger-ui', false)
            ->assertSee('/openapi.json', false);
    }
}
