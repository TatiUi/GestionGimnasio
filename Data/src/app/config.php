<?php
#-> = miembro de
#=> = asignación (indice = valor)
$container->set('config_db', function() {
    return(object) [
        'host' => $_ENV['DB_HOST'],
        'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
        'username' => $_ENV['DB_USER'],
        'password' => $_ENV['DB_PASSW'],
        'database' => $_ENV['DB_NAME'],
        'ssl_ca' => $_ENV['DB_SSL_CA'] ?? '',
        'charset' => 'utf8mb4'
    ];
});