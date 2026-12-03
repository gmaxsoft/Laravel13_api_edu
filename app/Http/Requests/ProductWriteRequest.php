<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductWriteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array{name: string, description: ?string, price: float}
     */
    public function productData(): array
    {
        /** @var array{name: string, description?: ?string, price: float|int|string} $validated */
        $validated = $this->validated();

        return [
            'name' => trim($validated['name']),
            'description' => array_key_exists('description', $validated)
                ? $validated['description']
                : null,
            'price' => round((float) $validated['price'], 2),
        ];
    }
}
