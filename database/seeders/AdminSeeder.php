<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin; // Pastikan ini mengarah ke model Admin Anda

class AdminSeeder extends Seeder
{       
    public function run()   
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'blibla@gmail.com', // Ganti dengan email yang diinginkan
            'password' => Hash::make('inidia1234') // Ganti dengan password yang diinginkan
        ]);
    }
}