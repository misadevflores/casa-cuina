<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Check the config value
echo "EVOLUTION_URL from env: " . ($_ENV['EVOLUTION_URL'] ?? 'NOT SET') . "\n";
echo "Config value: " . config('filament-evolution.api.base_url') . "\n";
