<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Annotations\OpenApi;
use OpenApi\Builder;
use OpenApi\Builder\Mode;
use RuntimeException;

final class OpenApiDocumentFactory
{
    public function __construct(
        private string $scanPath = '',
    ) {
        if ($this->scanPath === '') {
            $this->scanPath = app_path();
        }
    }

    public function build(): OpenApi
    {
        $result = (new Builder)
            ->setMode(Mode::CLASSIC)
            ->setVersion('3.1.0')
            ->addSource($this->scanPath)
            ->build();

        if (! $result->isValid() || $result->openApi() === null) {
            $messages = implode('; ', $result->errors());
            throw new RuntimeException(
                'OpenAPI generation failed'.($messages !== '' ? ': '.$messages : '.')
            );
        }

        return $result->openApi();
    }

    public function toJson(): string
    {
        return $this->build()->toJson();
    }
}
