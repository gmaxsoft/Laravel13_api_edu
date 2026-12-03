<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\OpenApi\OpenApiDocumentFactory;
use Illuminate\Http\Response;

final class DocsController extends Controller
{
    public function __construct(
        private OpenApiDocumentFactory $openApi,
    ) {}

    public function openapiJson(): Response
    {
        return response($this->openApi->toJson(), 200, [
            'Content-Type' => 'application/json; charset=utf-8',
        ]);
    }

    public function swaggerUi(): Response
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Products API (Laravel) – Swagger UI</title>
  <link rel="stylesheet" href="/swagger-ui/swagger-ui.css" />
  <style>
    body { margin: 0; background: #fafafa; }
    .topbar { display: none; }
  </style>
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="/swagger-ui/swagger-ui-bundle.js" crossorigin></script>
  <script src="/swagger-ui/swagger-ui-standalone-preset.js" crossorigin></script>
  <script>
    window.ui = SwaggerUIBundle({
      url: '/openapi.json',
      dom_id: '#swagger-ui',
      presets: [SwaggerUIBundle.presets.apis, SwaggerUIStandalonePreset],
      layout: 'StandaloneLayout',
      deepLinking: true,
      tryItOutEnabled: true,
      persistAuthorization: true,
    });
  </script>
</body>
</html>
HTML;

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=utf-8',
        ]);
    }
}
