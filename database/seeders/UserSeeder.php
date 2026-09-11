<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@ncf.co.id',
            'password' => bcrypt('admin'),
        ]);
        User::create([
            'name' => 'wira',
            'email' => 'wira_budi@ncf.co,id',
            'password' => bcrypt('admin'),
        ]);
        User::create([
            'name' => 'tria',
            'email' => 'tri@ncf.co.id',
            'password' => bcrypt('admin'),
        ]);
        User::create([
            'name' => 'Irgo',
            'email' => 'irgo@ncf.co.id',
            'password' => bcrypt('admin'),
        ]);
    }
}
