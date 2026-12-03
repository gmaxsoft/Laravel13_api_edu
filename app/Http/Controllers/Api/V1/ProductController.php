<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductWriteRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

final class ProductController extends Controller
{
    public function __construct(
        private ProductService $products,
    ) {}

    #[OA\Get(
        path: '/api/v1/products',
        operationId: 'listProducts',
        summary: 'Lista produktów',
        description: 'Paginacja, opcjonalny filtr `q` i sortowanie (allowlista).',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/Page'),
            new OA\Parameter(ref: '#/components/parameters/PerPage'),
            new OA\Parameter(ref: '#/components/parameters/Query'),
            new OA\Parameter(ref: '#/components/parameters/Sort'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista produktów',
                content: new OA\JsonContent(ref: '#/components/schemas/ProductList')
            ),
            new OA\Response(ref: '#/components/responses/ServerError', response: 500),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = max(1, (int) $request->query('per_page', 20));
        $q = $request->query('q');
        $sort = (string) $request->query('sort', 'id');

        return response()->json(
            $this->products->list(
                $page,
                $perPage,
                is_string($q) ? $q : null,
                $sort
            )
        );
    }

    #[OA\Get(
        path: '/api/v1/products/{product}',
        operationId: 'getProduct',
        summary: 'Szczegóły produktu',
        tags: ['Products'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/ProductId'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Produkt',
                content: new OA\JsonContent(ref: '#/components/schemas/Product')
            ),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/ServerError', response: 500),
        ]
    )]
    public function show(Product $product): JsonResponse
    {
        return response()->json($this->products->get($product));
    }

    #[OA\Post(
        path: '/api/v1/products',
        operationId: 'createProduct',
        summary: 'Utwórz produkt',
        security: [['ApiKeyAuth' => []]],
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/ProductWrite',
                examples: [
                    new OA\Examples(
                        example: 'demo',
                        summary: 'Demo',
                        value: ['name' => 'Telefon', 'description' => 'Smartfon demo', 'price' => 1999]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Utworzono',
                content: new OA\JsonContent(ref: '#/components/schemas/Product')
            ),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/ValidationError', response: 422),
            new OA\Response(ref: '#/components/responses/ServerError', response: 500),
        ]
    )]
    public function store(ProductWriteRequest $request): JsonResponse
    {
        return response()->json(
            $this->products->create($request->productData()),
            201
        );
    }

    #[OA\Put(
        path: '/api/v1/products/{product}',
        operationId: 'updateProduct',
        summary: 'Pełna aktualizacja produktu (PUT)',
        security: [['ApiKeyAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/ProductId'),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/ProductWrite',
                examples: [
                    new OA\Examples(
                        example: 'update',
                        summary: 'Update',
                        value: ['name' => 'Telefon X', 'description' => null, 'price' => 1899.5]
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Zaktualizowano',
                content: new OA\JsonContent(ref: '#/components/schemas/Product')
            ),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/ValidationError', response: 422),
            new OA\Response(ref: '#/components/responses/ServerError', response: 500),
        ]
    )]
    public function update(ProductWriteRequest $request, Product $product): JsonResponse
    {
        return response()->json(
            $this->products->replace($product, $request->productData())
        );
    }

    #[OA\Delete(
        path: '/api/v1/products/{product}',
        operationId: 'deleteProduct',
        summary: 'Usuń produkt',
        security: [['ApiKeyAuth' => []]],
        tags: ['Products'],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/ProductId'),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Usunięto (bez body)'),
            new OA\Response(ref: '#/components/responses/Unauthorized', response: 401),
            new OA\Response(ref: '#/components/responses/NotFound', response: 404),
            new OA\Response(ref: '#/components/responses/ServerError', response: 500),
        ]
    )]
    public function destroy(Product $product): Response
    {
        $this->products->delete($product);

        return response()->noContent();
    }
}
