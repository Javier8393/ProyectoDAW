<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$path = dirname(__DIR__).'/.env.local';
if (file_exists($path)) {
    echo "Se conserva el archivo .env.local existente.\n";
    exit(0);
}

$secret = bin2hex(random_bytes(32));
umask(0077);
$stream = fopen($path, 'x');
if (!$stream || !fwrite($stream, "APP_SECRET=$secret\n")) {
    throw new RuntimeException('No se pudo crear .env.local');
}
fclose($stream);
echo "Se ha generado el secreto local.\n";
