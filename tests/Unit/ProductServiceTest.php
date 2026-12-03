<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_applies_allowlisted_sort_and_search(): void
    {
        Product::factory()->create(['name' => 'Zebra', 'price' => 10]);
        Product::factory()->create(['name' => 'Apple Phone', 'price' => 30]);
        Product::factory()->create(['name' => 'Banana', 'price' => 20]);

        $service = new ProductService;
        $result = $service->list(1, 20, 'Phone', '-price');

        $this->assertSame(1, $result['meta']['total']);
        $this->assertSame('Apple Phone', $result['data'][0]['name']);
    }
}
