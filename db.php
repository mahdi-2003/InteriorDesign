<?php
$host = "127.0.0.1";
$dbname = "interior_design";
$username = "design_user";
$password = getenv("DB_PASSWORD");

$pdo = new PDO(
    "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);

