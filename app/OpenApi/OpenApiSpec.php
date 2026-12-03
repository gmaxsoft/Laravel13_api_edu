<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/**
 * Root OpenAPI document + shared components (code-first).
 */
#[OA\Info(
    title: 'Products API (Laravel)',
    version: '1.0.0',
    summary: 'Przykładowe REST API CRUD produktów (Laravel 13)',
    description: 'Maks. 5 endpointów biznesowych. Mutacje (POST/PUT/DELETE) wymagają nagłówka `X-API-Key`.'
)]
#[OA\Server(url: 'http://localhost:8081', description: 'Lokalny serwer developerski (`composer start`)')]
#[OA\Tag(name: 'Products', description: 'Operacje na produktach')]
#[OA\SecurityScheme(
    securityScheme: 'ApiKeyAuth',
    type: 'apiKey',
    name: 'X-API-Key',
    in: 'header',
    description: 'Wartość z `.env` → `API_KEY` (domyślnie `dev-secret-key-change-me`)'
)]
#[OA\Schema(
    schema: 'Product',
    required: ['id', 'name', 'price'],
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'price', type: 'number', format: 'float'),
        new OA\Property(property: 'created_at', type: 'string', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', nullable: true),
    ]
)]
#[OA\Schema(
    schema: 'ProductWrite',
    required: ['name', 'price'],
    properties: [
        new OA\Property(property: 'name', type: 'string', minLength: 1, maxLength: 255),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'price', type: 'number', minimum: 0),
    ]
)]
#[OA\Schema(
    schema: 'ProductList',
    required: ['data', 'meta'],
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Product')
        ),
        new OA\Property(
            property: 'meta',
            properties: [
                new OA\Property(property: 'page', type: 'integer'),
                new OA\Property(property: 'per_page', type: 'integer'),
                new OA\Property(property: 'total', type: 'integer'),
            ],
            type: 'object',
            required: ['page', 'per_page', 'total']
        ),
    ]
)]
#[OA\Schema(
    schema: 'Problem',
    properties: [
        new OA\Property(property: 'type', type: 'string'),
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'status', type: 'integer'),
        new OA\Property(property: 'detail', type: 'string'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string')
            )
        ),
    ]
)]
#[OA\Parameter(
    name: 'page',
    parameter: 'Page',
    in: 'query',
    schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
)]
#[OA\Parameter(
    name: 'per_page',
    parameter: 'PerPage',
    in: 'query',
    schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 20)
)]
#[OA\Parameter(
    name: 'q',
    parameter: 'Query',
    in: 'query',
    description: 'Filtr LIKE po name/description',
    schema: new OA\Schema(type: 'string')
)]
#[OA\Parameter(
    name: 'sort',
    parameter: 'Sort',
    in: 'query',
    description: 'Allowlista sortowania',
    schema: new OA\Schema(
        type: 'string',
        default: 'id',
        enum: ['id', 'name', 'price', '-id', '-name', '-price']
    )
)]
#[OA\Parameter(
    name: 'product',
    parameter: 'ProductId',
    in: 'path',
    required: true,
    schema: new OA\Schema(type: 'integer', minimum: 1)
)]
#[OA\Response(
    response: 'BadRequest',
    description: 'Niepoprawne żądanie (np. zły JSON)',
    content: [
        new OA\MediaType(
            mediaType: 'application/problem+json',
            schema: new OA\Schema(ref: '#/components/schemas/Problem')
        ),
    ]
)]
#[OA\Response(
    response: 'Unauthorized',
    description: 'Brak lub zły API Key',
    content: [
        new OA\MediaType(
            mediaType: 'application/problem+json',
            schema: new OA\Schema(ref: '#/components/schemas/Problem')
        ),
    ]
)]
#[OA\Response(
    response: 'NotFound',
    description: 'Nie znaleziono zasobu',
    content: [
        new OA\MediaType(
            mediaType: 'application/problem+json',
            schema: new OA\Schema(ref: '#/components/schemas/Problem')
        ),
    ]
)]
#[OA\Response(
    response: 'ValidationError',
    description: 'Błąd walidacji',
    content: [
        new OA\MediaType(
            mediaType: 'application/problem+json',
            schema: new OA\Schema(ref: '#/components/schemas/Problem')
        ),
    ]
)]
#[OA\Response(
    response: 'ServerError',
    description: 'Błąd serwera',
    content: [
        new OA\MediaType(
            mediaType: 'application/problem+json',
            schema: new OA\Schema(ref: '#/components/schemas/Problem')
        ),
    ]
)]
final class OpenApiSpec {}
