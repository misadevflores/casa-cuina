<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "User count before: " . App\Models\User::count() . "\n";

App\Models\User::truncate();

echo "All users deleted.\n";
echo "User count after: " . App\Models\User::count() . "\n";
