<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

final class ProductService
{
    /** @var array<string, array{0: string, 1: string}> */
    private const SORT_ALLOWLIST = [
        'id' => ['id', 'asc'],
        'name' => ['name', 'asc'],
        'price' => ['price', 'asc'],
        '-id' => ['id', 'desc'],
        '-name' => ['name', 'desc'],
        '-price' => ['price', 'desc'],
    ];

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{page: int, per_page: int, total: int}}
     */
    public function list(int $page, int $perPage, ?string $q, string $sort): array
    {
        $page = max(1, $page);
        $perPage = min(100, max(1, $perPage));

        if (! isset(self::SORT_ALLOWLIST[$sort])) {
            $sort = 'id';
        }

        [$column, $direction] = self::SORT_ALLOWLIST[$sort];

        $query = Product::query();
        $this->applySearch($query, $q);
        $query->orderBy($column, $direction);

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $paginator->getCollection()
                ->map(static fn (Product $product): array => $product->toApiArray())
                ->values()
                ->all(),
            'meta' => [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function get(Product $product): array
    {
        return $product->toApiArray();
    }

    /**
     * @param  array{name: string, description: ?string, price: float}  $data
     * @return array<string, mixed>
     */
    public function create(array $data): array
    {
        $product = Product::query()->create($data);

        return $product->toApiArray();
    }

    /**
     * @param  array{name: string, description: ?string, price: float}  $data
     * @return array<string, mixed>
     */
    public function replace(Product $product, array $data): array
    {
        $product->fill($data);
        $product->save();

        return $product->fresh()?->toApiArray() ?? $product->toApiArray();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    /**
     * @param  Builder<Product>  $query
     */
    private function applySearch(Builder $query, ?string $q): void
    {
        if ($q === null || $q === '') {
            return;
        }

        $query->where(function (Builder $builder) use ($q): void {
            $builder
                ->where('name', 'like', '%'.$q.'%')
                ->orWhere('description', 'like', '%'.$q.'%');
        });
    }
}
