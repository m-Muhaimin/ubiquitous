<?php

/**
 * Load environment variables from .env file
 */
function loadEnvironmentVariables($path) {
    if (!file_exists($path . '/.env')) {
        return false;
    }

    $lines = file($path . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse the line
        list($name, $value) = explode('=', $line, 2) + [null, null];
        
        $name = trim($name);
        $value = trim($value);
        
        // Remove quotes if present
        if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
            $value = substr($value, 1, -1);
        } elseif (str_starts_with($value, "'") && str_ends_with($value, "'")) {
            $value = substr($value, 1, -1);
        }
        
        if ($name !== null && $value !== null) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
    
    return true;
}

// Load environment variables
loadEnvironmentVariables(__DIR__ . '/..');

// Load application configuration
$config = require __DIR__ . '/../config/app.php';

// Set default timezone
date_default_timezone_set($config['timezone']);

// Error reporting
if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Helper function to get configuration values
function config($key, $default = null) {
    global $config;
    
    if (is_null($key)) {
        return $config;
    }
    
    if (isset($config[$key])) {
        return $config[$key];
    }
    
    foreach (explode('.', $key) as $segment) {
        if (is_array($config) && array_key_exists($segment, $config)) {
            $config = $config[$segment];
        } else {
            return $default;
        }
    }
    
    return $config;
}

// Helper function to get environment variables
function env($key, $default = null) {
    $value = getenv($key);
    
    if ($value === false) {
        return $default;
    }
    
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'empty':
        case '(empty)':
            return '';
        case 'null':
        case '(null)':
            return null;
    }
    
    return $value;
}

// Include this file at the beginning of your application's entry point (e.g., index.php)
function api_base_url() {
    $cfg = config('api');
    return rtrim(is_array($cfg) && isset($cfg['base_url']) ? $cfg['base_url'] : 'http://localhost:8000', '/');
}
