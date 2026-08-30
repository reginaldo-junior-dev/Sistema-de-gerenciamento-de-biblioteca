<?php

function getConfig($key, $default = '') {
    $env = getenv($key);
    if ($env !== false && $env !== '') {
        return $env;
    }
    
    $configFile = __DIR__ . '/.env';
    if (file_exists($configFile)) {
        $lines = file($configFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) {
                continue;
            }
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $envKey = trim($parts[0]);
                $envValue = trim($parts[1]);
                if ($envKey === $key) {
                    return $envValue;
                }
            }
        }
    }
    
    return $default;
}

$DB_HOST = getConfig('DB_HOST', 'localhost');
$DB_USER = getConfig('DB_USER', 'root');
$DB_PASS = getConfig('DB_PASS', '');
$DB_NAME = getConfig('DB_NAME', 'biblioteca_senai');

$MAIL_HOST     = getConfig('MAIL_HOST', 'smtp.gmail.com');
$MAIL_USERNAME = getConfig('MAIL_USERNAME', '');
$MAIL_PASSWORD = getConfig('MAIL_PASSWORD', '');
$MAIL_PORT     = (int)getConfig('MAIL_PORT', '465');
$MAIL_ENCRYPT  = getConfig('MAIL_ENCRYPT', 'ssl');
$MAIL_FROM     = getConfig('MAIL_FROM', '');

$APP_URL       = getConfig('APP_URL', 'http://localhost:5173');
$PHP_URL       = getConfig('PHP_URL', 'http://localhost:8080');

$APP_DEBUG     = strtolower(getConfig('APP_DEBUG', 'false')) === 'true';

if ($APP_DEBUG) {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}
