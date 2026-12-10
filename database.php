<?php

function sdocDatabaseConfig(?string $database = null): array
{
    $password = getenv('DB_PASSWORD');
    return [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'name' => $database ?? (getenv('DB_NAME') ?: 'sdoc'),
        'user' => getenv('DB_USER') ?: 'root',
        'password' => $password === false ? '' : $password,
    ];
}

function sdocPdo(?string $database = null, string $charset = 'utf8mb4', array $options = []): PDO
{
    $config = sdocDatabaseConfig($database);
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['name']};charset=$charset";
    return new PDO($dsn, $config['user'], $config['password'], $options);
}

function sdocMysqli(): mysqli
{
    $config = sdocDatabaseConfig();
    return new mysqli($config['host'], $config['user'], $config['password'], $config['name'], $config['port']);
}
