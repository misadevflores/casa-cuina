<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Load Laravel config
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Evolution API connection...\n\n";

$client = app(\WallaceMartinss\FilamentEvolution\Services\EvolutionClient::class);

echo "Base URL: " . $client->getBaseUrl() . "\n";
echo "Is configured: " . ($client->isConfigured() ? 'Yes' : 'No') . "\n\n";

try {
    // Test a simple API call - fetch instances
    echo "Testing API connection by fetching instances...\n";
    $response = $client->fetchInstance('test-instance'); // This will test the connection

    echo "✅ Success! API is responding.\n";
    echo "Response: " . json_encode($response, JSON_PRETTY_PRINT) . "\n";

} catch (\WallaceMartinss\FilamentEvolution\Exceptions\EvolutionApiException $e) {
    echo "❌ API Error: " . $e->getMessage() . "\n";

    if (str_contains($e->getMessage(), 'cURL error')) {
        echo "\nPossible issues:\n";
        echo "- Check if the Evolution API server is running\n";
        echo "- Verify the URL is correct: " . $client->getBaseUrl() . "\n";
        echo "- Check network connectivity\n";
        echo "- Verify API key is set correctly\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";

    if (str_contains($e->getMessage(), 'cURL error')) {
        echo "\nPossible issues:\n";
        echo "- Check if the Evolution API server is running\n";
        echo "- Verify the URL is correct: " . $client->getBaseUrl() . "\n";
        echo "- Check network connectivity\n";
        echo "- Verify API key is set correctly\n";
    }
}
