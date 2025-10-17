<?php
// Minimal bootstrap to test Eloquent user creation
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

// Make kernel
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $user = User::create([
        'name' => 'Copilot Test',
        'email' => 'copilot_test@example.com',
        'password' => Hash::make('Password123!'),
    ]);
    echo "Created user id: {$user->id}\n";

    // cleanup
    User::where('email', 'copilot_test@example.com')->delete();
    echo "Deleted test user\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
