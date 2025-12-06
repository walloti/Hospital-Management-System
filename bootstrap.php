<?php

// Bootstrap: load composer autoload and .env (if vlucas/phpdotenv is installed)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

if (class_exists(\Dotenv\Dotenv::class) && file_exists(__DIR__ . '/.env')) {
    \Dotenv\Dotenv::createImmutable(__DIR__)->load();
}

// ...existing code...