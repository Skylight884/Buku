<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
  public function run(): void
{
    User::firstOrCreate(
        ['username' => 'admin'],
        [
            'name'     => 'Administrator',
            'email'    => 'admin@local.test',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'nis'      => null
        ]
    );
}
}


