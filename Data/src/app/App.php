<?php

use Slim\Factory\AppFactory; #Permite usar la clase AppFactory de Slim para crear una instancia de la aplicación
use DI\Container; #Permite usar la clase Container de PHP-DI para crear un contenedor de dependencias

require __DIR__ . '/../../vendor/autoload.php';

#::=>se usa para acceder a métodos estáticos de una clase
$container = new Container();
$dotenv = Dotenv\Dotenv::createImmutable('/var/www/html');
$dotenv->safeLoad();

AppFactory::setContainer($container);

$app = AppFactory::create();
$app->addBodyParsingMiddleware();


require_once "routes.php";
require_once "config.php";
require_once "conexion.php";
require_once "eloquent.php";

$app->add(function (
    \Psr\Http\Message\ServerRequestInterface $request,
    \Psr\Http\Server\RequestHandlerInterface $handler
) use ($app): \Psr\Http\Message\ResponseInterface {
    $path = $request->getUri()->getPath();
    if ($path !== '/api' && !str_starts_with($path, '/api/')) {
        return $handler->handle($request);
    }

    $expectedKey = $_ENV['DATA_API_KEY'] ?? '';
    if ($expectedKey === '') {
        $response = $app->getResponseFactory()->createResponse(503);
        $response->getBody()->write(json_encode([
            'error' => 'Data API key is not configured.',
        ]));
        return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
    }

    $providedKey = $request->getHeaderLine('X-Internal-Api-Key');
    if (!hash_equals($expectedKey, $providedKey)) {
        $response = $app->getResponseFactory()->createResponse(401);
        $response->getBody()->write(json_encode([
            'error' => 'Unauthorized.',
        ]));
        return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
    }

    return $handler->handle($request);
});

$app->run();