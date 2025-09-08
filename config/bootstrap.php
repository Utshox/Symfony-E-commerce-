<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (!class_exists(Dotenv::class)) {
    throw new \RuntimeException('Please run composer install to initialize project dependencies.');
}

(Dotenv::class)->loadEnv(dirname(__DIR__).'/.env');
