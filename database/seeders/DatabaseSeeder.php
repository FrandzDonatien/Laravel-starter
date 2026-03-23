<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@app.com'], [
            'name'              => 'Administrateur',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        User::firstOrCreate(['email' => 'user@app.com'], [
            'name'              => 'Utilisateur Test',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        if (app()->isLocal()) {
            User::factory(20)->create();
            User::factory(3)->admin()->create();
            User::factory(5)->manager()->create();
        }
    }
}
