<?php

require_once 'vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Load Laravel config
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 Testing WhatsApp Booking Integration\n";
echo "=====================================\n\n";

// Check configuration
$client = app(\WallaceMartinss\FilamentEvolution\Services\EvolutionClient::class);
echo "✅ EvolutionClient loaded\n";

$defaultInstance = config('filament-evolution.default_instance');
if ($defaultInstance) {
    echo "✅ Default instance configured: {$defaultInstance}\n";
} else {
    echo "❌ No default instance configured. Set EVOLUTION_DEFAULT_INSTANCE in .env\n";
    echo "   Example: EVOLUTION_DEFAULT_INSTANCE=my-instance-name\n\n";
    exit(1);
}

if ($client->isConfigured()) {
    echo "✅ Evolution API is configured\n";
} else {
    echo "❌ Evolution API not configured. Check EVOLUTION_URL and EVOLUTION_API_KEY in .env\n\n";
    exit(1);
}

// Test creating a booking
echo "\n📝 Creating test booking...\n";

try {
    $booking = \App\Models\Booking::create([
        'customer_name' => 'Test Customer',
        'phone_number' => '59162153126', // Spanish mobile number
        'email' => 'test@example.com',
        'booking_date' => now()->addDays(1),
        'booking_time' => '20:00',
        'guest_count' => 4,
        'notes' => 'Test booking for WhatsApp integration',
        'in_person' => true,
    ]);

    echo "✅ Booking created with ID: {$booking->id}\n";
    echo "📱 WhatsApp message should be sent automatically\n";
    echo "   Check your logs at storage/logs/laravel.log for details\n";

    // Clean up test booking
    $booking->delete();
    echo "🧹 Test booking cleaned up\n";

} catch (\Exception $e) {
    echo "❌ Error creating booking: {$e->getMessage()}\n";
}

echo "\n🎯 Test completed!\n";
echo "If you see 'WhatsApp booking confirmation sent' in the logs, the integration is working.\n";
echo "Make sure your WhatsApp instance is connected and the phone number is valid.\n";
