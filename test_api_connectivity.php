<?php

$url = 'https://evolution-api-production-c8bd.up.railway.app/';

echo "Testing connectivity to Evolution API server...\n";
echo "URL: $url\n\n";

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 10, // 10 seconds timeout
        'ignore_errors' => true,
    ]
]);

$start = microtime(true);
$response = file_get_contents($url, false, $context);
$end = microtime(true);

$time = round(($end - $start) * 1000, 2);

if ($response === false) {
    echo "❌ Connection failed after {$time}ms\n";
    echo "Error: " . error_get_last()['message'] . "\n\n";

    echo "Possible causes:\n";
    echo "1. Server is down or unreachable\n";
    echo "2. Network connectivity issues\n";
    echo "3. Firewall blocking the connection\n";
    echo "4. DNS resolution issues\n";
} else {
    echo "✅ Connection successful in {$time}ms\n";
    echo "Response length: " . strlen($response) . " bytes\n";

    // Check if it's a valid response
    if (strpos($response, 'Evolution API') !== false || strpos($response, 'api') !== false) {
        echo "✅ Response appears to be from Evolution API\n";
    } else {
        echo "⚠️  Response may not be from Evolution API\n";
        echo "First 200 chars: " . substr($response, 0, 200) . "...\n";
    }
}

echo "\nTesting specific endpoint: /instance/create\n";
$createUrl = $url . 'instance/create';
echo "URL: $createUrl\n";

$start = microtime(true);
$createResponse = file_get_contents($createUrl, false, $context);
$end = microtime(true);

$time = round(($end - $start) * 1000, 2);

if ($createResponse === false) {
    echo "❌ /instance/create endpoint failed after {$time}ms\n";
    echo "Error: " . error_get_last()['message'] . "\n";
} else {
    echo "✅ /instance/create endpoint responded in {$time}ms\n";
    echo "Response length: " . strlen($createResponse) . " bytes\n";
}
