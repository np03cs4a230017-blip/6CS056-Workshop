<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Look the admin up by email only, so running the seeder again
        // updates the same account instead of creating a duplicate.
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
            ]
        );

        // "role" is deliberately not mass assignable (so nobody can register
        // as admin), therefore it is set explicitly here.
        $admin->forceFill(['role' => 'admin'])->save();
    }
}
