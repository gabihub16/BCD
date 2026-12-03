<?php

$host = getenv("DB_HOST") ?: "localhost";
$porta = getenv("DB_PORT") ?: "5432";
$banco = getenv("DB_NAME") ?: "almoxarifado";
$usuario = getenv("DB_USER") ?: "postgres";
$senha = getenv("DB_PASSWORD") ?: "";

$pdo = new PDO(
    "pgsql:host=$host;port=$porta;dbname=$banco",
    $usuario,
    $senha,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
