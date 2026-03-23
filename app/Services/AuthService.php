<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Nom du device passé par Flutter (ex: "iPhone de Jean", "Pixel 7")
        $deviceName = $data['device_name'] ?? 'mobile';
        $token = $user->createToken($deviceName)->plainTextToken;

        return compact('user', 'token');
    }

    public function login(array $credentials): array|false
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return false;
        }

        $deviceName = $credentials['device_name'] ?? 'mobile';
        $token      = $user->createToken($deviceName)->plainTextToken;

        return compact('user', 'token');
    }
}
