<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = 'admin@gmail.com';
        $plain = 'admin123';

        User::updateOrCreate(
            ['email' => $email],
            [
                'first_name' => 'Site',
                'last_name'  => 'Admin',
                'student_id' => '0000',
                'password'   => Hash::make($plain),
                'is_admin'   => 1,
            ]
        );

        $this->command->info('✅ Admin user created/updated: '.$email);
    }
}
