<?php

declare(strict_types=1);

use App\OpenApi\OpenApiDocumentFactory;
use Illuminate\Contracts\Console\Kernel;

require dirname(__DIR__).'/vendor/autoload.php';

$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$target = dirname(__DIR__).'/public/openapi.json';
$json = (new OpenApiDocumentFactory)->toJson();

if (file_put_contents($target, $json.PHP_EOL) === false) {
    fwrite(STDERR, "Nie udało się zapisać {$target}\n");
    exit(1);
}

fwrite(STDOUT, "OpenAPI exported → public/openapi.json\n");
