<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Admin ppdb',
            'email'=>'admin@gmail.com',
            'password'=>bcrypt('admin123'),
            'role'=>'admin'
        ]);

        User::create([
            'name'=>'Panitia ppdb',
            'email'=>'panitia@gmail.com',
            'password'=>bcrypt('panitia123'),
            'role'=>'panitia'
        ]);

    }
}
