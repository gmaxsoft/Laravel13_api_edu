<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$source = $root.'/vendor/swagger-api/swagger-ui/dist';
$target = $root.'/public/swagger-ui';

if (! is_dir($source)) {
    fwrite(STDERR, "Brak źródła Swagger UI: {$source}\nUruchom: composer install\n");
    exit(1);
}

$files = [
    'swagger-ui.css',
    'swagger-ui-bundle.js',
    'swagger-ui-standalone-preset.js',
    'favicon-16x16.png',
    'favicon-32x32.png',
    'oauth2-redirect.html',
    'oauth2-redirect.js',
];

if (! is_dir($target) && ! mkdir($target, 0755, true) && ! is_dir($target)) {
    fwrite(STDERR, "Nie można utworzyć katalogu: {$target}\n");
    exit(1);
}

foreach ($files as $file) {
    $from = $source.'/'.$file;
    if (! is_file($from)) {
        fwrite(STDERR, "Pominięto brakujący plik: {$file}\n");

        continue;
    }
    if (! copy($from, $target.'/'.$file)) {
        fwrite(STDERR, "Kopiowanie nie powiodło się: {$file}\n");
        exit(1);
    }
}

fwrite(STDOUT, "Swagger UI assets → public/swagger-ui/\n");
