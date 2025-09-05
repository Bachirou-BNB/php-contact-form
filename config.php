<?php

// Lire le fichier .env
$env = parse_ini_file(__DIR__ . '/.env');

// Variables accessibles
$host = $env['DB_HOST'];
$dbname = $env['DB_NAME'];
$username = $env['DB_USER'];
$password = $env['DB_PASS'];
$admin_email = $env['ADMIN_EMAIL'];

?>
