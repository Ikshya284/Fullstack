<?php

if (PHP_SAPI === 'cli-server') {
    // Local PHP development server
    $host = '127.0.0.1';
    $port = 3307;
} else {
    // Hosted server
    $host = 'localhost';
    $port = 3306;
}

$db = 'your_database_name';
$user = 'your_username';
$pass = 'your_password';

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

?>