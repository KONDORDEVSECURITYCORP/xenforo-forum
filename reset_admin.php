<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\UserAuthenticate;
use App\Models\UserProfile;
use App\Models\UserOption;
use App\Models\UserPrivacy;

$now = time();

// Find or create admin user
$user = User::where('username', 'Admin')->first();

if (!$user) {
    $user = User::create([
        'username' => 'Admin',
        'email' => 'admin@forum.com',
        'user_group_id' => 4,
        'secondary_group_ids' => '',
        'register_date' => $now,
        'last_activity' => $now,
        'user_state' => 'valid',
        'timezone' => 'UTC',
        'is_admin' => 1,
        'is_staff' => 1,
        'is_moderator' => 1,
    ]);
    echo "Admin user created!\n";
}

// Update or create authentication
$auth = UserAuthenticate::where('user_id', $user->user_id)->first();
if (!$auth) {
    $auth = new UserAuthenticate();
    $auth->user_id = $user->user_id;
}
$auth->setPassword('admin123');
$auth->save();

// Ensure profile exists
UserProfile::firstOrCreate(['user_id' => $user->user_id]);
UserOption::firstOrCreate(['user_id' => $user->user_id]);
UserPrivacy::firstOrCreate(['user_id' => $user->user_id]);

// Update user state
$user->update([
    'user_state' => 'valid',
    'is_banned' => 0,
]);

echo "=================================\n";
echo "Admin credentials reset!\n";
echo "Username: Admin\n";
echo "Password: admin123\n";
echo "=================================\n";
