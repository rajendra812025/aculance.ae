<?php
// Set error reporting for debugging (optional)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define the path to the Laravel application's public directory
$laravel_public_path = __DIR__ . '/public';

// Set the environment variable (optional, useful for specific configurations)
if (file_exists($laravel_public_path . '/.env')) {
    $_ENV['APP_ENV'] = 'production'; // Set the environment to production or local if required
}

// Set up autoloading for the Laravel application
require $laravel_public_path . '/index.php';