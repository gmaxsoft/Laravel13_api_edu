<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_products_with_meta(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/products');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'description', 'price', 'created_at', 'updated_at']],
                'meta' => ['page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.total', 3);
    }

    public function test_filters_and_sorts_products(): void
    {
        Product::factory()->create(['name' => 'Alpha Phone', 'price' => 100]);
        Product::factory()->create(['name' => 'Beta Case', 'price' => 50]);
        Product::factory()->create(['name' => 'Gamma Cable', 'price' => 20]);

        $response = $this->getJson('/api/v1/products?q=Phone&sort=-price');

        $response
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.name', 'Alpha Phone');
    }

    public function test_shows_product(): void
    {
        $product = Product::factory()->create(['name' => 'Demo']);

        $this->getJson('/api/v1/products/'.$product->id)
            ->assertOk()
            ->assertJsonPath('name', 'Demo')
            ->assertJsonPath('id', $product->id);
    }

    public function test_store_requires_api_key(): void
    {
        $this->postJson('/api/v1/products', [
            'name' => 'Telefon',
            'description' => 'Demo',
            'price' => 1999,
        ])
            ->assertUnauthorized()
            ->assertHeader('Content-Type', 'application/problem+json; charset=utf-8');
    }

    public function test_creates_updates_and_deletes_product_with_api_key(): void
    {
        $headers = ['X-API-Key' => 'test-api-key'];

        $create = $this->postJson('/api/v1/products', [
            'name' => 'Telefon',
            'description' => 'Demo',
            'price' => 1999,
        ], $headers);

        $create
            ->assertCreated()
            ->assertJsonPath('name', 'Telefon')
            ->assertJsonPath('price', 1999);

        $id = $create->json('id');
        $this->assertIsInt($id);

        $this->putJson('/api/v1/products/'.$id, [
            'name' => 'Telefon X',
            'description' => null,
            'price' => 1899.5,
        ], $headers)
            ->assertOk()
            ->assertJsonPath('name', 'Telefon X')
            ->assertJsonPath('description', null)
            ->assertJsonPath('price', 1899.5);

        $this->deleteJson('/api/v1/products/'.$id, [], $headers)
            ->assertNoContent();

        $this->getJson('/api/v1/products/'.$id)
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/problem+json; charset=utf-8');
    }

    public function test_validation_error_returns_problem_details(): void
    {
        $this->postJson('/api/v1/products', [
            'name' => '',
            'price' => -1,
        ], ['X-API-Key' => 'test-api-key'])
            ->assertUnprocessable()
            ->assertHeader('Content-Type', 'application/problem+json; charset=utf-8')
            ->assertJsonStructure(['type', 'title', 'status', 'detail', 'errors']);
    }
}
