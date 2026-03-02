<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            "title"=>"Cien años de soledad",
            "author"=>"Octavio Paz",
            "stock"=>20,
            "price"=>120,
            "user_id"=>1,
            "pages"=>325
        ]);
        DB::table('books')->insert([
            "title"=>"Lestat el vampiro",
            "author"=>"Anne Rice",
            "stock"=>20,
            "price"=>120,
            "user_id"=>2,
            "pages"=>600
        ]);
        DB::table('books')->insert([
            "title"=>"Como agua para chocolate",
            "author"=>"Elena Garro",
            "stock"=>20,
            "price"=>120,
            "user_id"=>3,
            "pages"=>327
        ]);
    }
}
