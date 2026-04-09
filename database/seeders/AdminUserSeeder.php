<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserAuthenticate;
use App\Models\UserOption;
use App\Models\UserPrivacy;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = time();

        // Check if admin exists
        $existingAdmin = User::where('username', 'Admin')->first();
        if ($existingAdmin) {
            $this->command->info('Admin user already exists!');
            return;
        }

        // Create admin user
        $user = User::create([
            'username' => 'Admin',
            'email' => 'admin@forum.com',
            'user_group_id' => 4, // Administrative
            'secondary_group_ids' => '',
            'register_date' => $now,
            'last_activity' => $now,
            'user_state' => 'valid',
            'timezone' => 'UTC',
            'is_admin' => 1,
            'is_staff' => 1,
            'is_moderator' => 1,
        ]);

        // Create authentication record
        $auth = new UserAuthenticate(['user_id' => $user->user_id]);
        $auth->setPassword('admin123');
        $auth->save();

        // Create profile
        UserProfile::create([
            'user_id' => $user->user_id,
        ]);

        // Create options
        UserOption::create([
            'user_id' => $user->user_id,
        ]);

        // Create privacy settings
        UserPrivacy::create([
            'user_id' => $user->user_id,
        ]);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Username: Admin');
        $this->command->info('Password: admin123');
    }
}
