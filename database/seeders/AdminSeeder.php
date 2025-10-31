<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            "name" => "Mostafa Elshehawey",
            "email" => "mostafa@gmail.com",
            "phone" => "01095766001",
            "password" => Hash::make("123654789"),
        ]);
    }
}
