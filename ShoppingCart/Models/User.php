<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class User
{
    public function findByCredentials($username, $password)
    {
        return DB::table('users')
            ->where('username', $username)
            ->where('password', $password)
            ->first();
    }

    public function create(array $data)
    {
        return DB::table('users')->insert([
            'username' => $data['username'],
            'password' => $data['password'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}