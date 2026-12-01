<?php
$container->set('config', function () {
    return (object) [
        'api_data' => rtrim($_ENV['API_DATA'], '/'),
        'data_api_key' => $_ENV['DATA_API_KEY'] ?? '',
        'key' => $_ENV['KEY'],
        'timeout'=> (float) ($_ENV['API_TIMEOUT'] ?? 5),
        'jwt_ttl' => (int) ($_ENV['JWT_TTL'] ?? 3600)
    ];
});

$container->set(\App\Services\DataService::class, function($container){
    #permite crear una instancia de la clase DataService y pasarle la configuración obtenida del contenedor
    return new \App\Services\DataService($container->get('config'));
});