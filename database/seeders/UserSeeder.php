<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            "name"=>"Israel Duran",
            "email"=>"israel_duran@outlook.com",
            "password"=>Hash::make("sanguisetcinis")
        ]);
        DB::table('users')->insert([
            "name"=>"Axa Duran",
            "email"=>"darkyletter@outlook.com",
            "password"=>Hash::make("password")
        ]);
        DB::table('users')->insert([
            "name"=>"Diana Martinez",
            "email"=>"dmartinez@outlook.com",
            "password"=>Hash::make("password")
        ]);
    }
}
