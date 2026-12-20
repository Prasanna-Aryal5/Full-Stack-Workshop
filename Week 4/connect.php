<?php
// connect.php - makes ONE PDO connection called $pdo.
// Every page that uses the database requires connect.php first, then functions.php.

require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // errors become exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // rows come back as ['Title' => '...']
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());                               // the real error, kept private
    exit('Something went wrong. Please try again.');           // a safe message for visitors
}
