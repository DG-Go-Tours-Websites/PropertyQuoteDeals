<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContentSeeder::class);

        $email = config('site.seed_admin.email');
        $password = config('site.seed_admin.password');
        if ($password && ! User::where('email', $email)->exists()) {
            User::create(['name' => 'Administrator', 'email' => $email, 'password' => $password, 'role' => 'admin']);
        }
    }
}
