<?php

// Iniatlize DB connection

$host = 'localhost';
// Reminder to self: clean these up after project is graded.
$dbname = 'dbku2pm384d80z';
$username = 'uao6ynjaiyewm';
$password = 'bongo3934';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to connect to database.');
}
