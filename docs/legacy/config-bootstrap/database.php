<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

$host = (string) env('DB_HOST', '127.0.0.1');
$port = (int) env('DB_PORT', 3306);
$database = (string) env('DB_DATABASE', 'hris');
$username = (string) env('DB_USERNAME', 'root');
$password = (string) env('DB_PASSWORD', '');
$charset = (string) env('DB_CHARSET', 'utf8mb4');

$mysqli = new mysqli($host, $username, $password, $database, $port);

if ($mysqli->connect_errno) {
    throw new RuntimeException('Database connection failed.');
}

if (! $mysqli->set_charset($charset)) {
    throw new RuntimeException('Failed to set database charset.');
}

return $mysqli;
