<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario NORMAL
        $normal = User::firstOrCreate(
            ['email' => 'marian@gmail.com'],
            [
                'name' => 'Marian Juarez',
                'password' => Hash::make('marian123'),
            ]
        );
        $normal->assignRole('normal');

        // Usuario PREMIUM
        $premium = User::firstOrCreate(
            ['email' => 'romina@gmail.com'],
            [
                'name' => 'Romina Flores',
                'password' => Hash::make('romina123'),
            ]
        );
        $premium->assignRole('premium');
    }
}
