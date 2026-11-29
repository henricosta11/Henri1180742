<?php
declare(strict_types=1);

// FRONT CONTROLLER: todas as requisicoes passam por aqui.
require __DIR__ . '/../app/helpers.php';

spl_autoload_register(function (string $class): void {
    if (strncmp($class, 'App\\', 4) !== 0) return;
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});

App\Core\Session::start();

$router = new App\Core\Router();
require __DIR__ . '/../app/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
