<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuTemplate;

class MenuTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (MenuTemplate::count()) return;
        MenuTemplate::insert([
            ['name'=>'Nasi Goreng',  'category'=>'Makanan','avg_price'=>20000,'prep_time'=>10,'spicy_level'=>1],
            ['name'=>'Mie Ayam',     'category'=>'Makanan','avg_price'=>15000,'prep_time'=>8, 'spicy_level'=>0],
            ['name'=>'Ayam Geprek',  'category'=>'Makanan','avg_price'=>18000,'prep_time'=>10,'spicy_level'=>2],
            ['name'=>'Seblak',       'category'=>'Makanan','avg_price'=>20000,'prep_time'=>15,'spicy_level'=>2],
            ['name'=>'Bakso',        'category'=>'Makanan','avg_price'=>17000,'prep_time'=>8, 'spicy_level'=>1],
            ['name'=>'Soto Ayam',    'category'=>'Makanan','avg_price'=>18000,'prep_time'=>8, 'spicy_level'=>0],
            ['name'=>'Nasi Padang',  'category'=>'Makanan','avg_price'=>25000,'prep_time'=>5, 'spicy_level'=>1],
            ['name'=>'Gado-gado',    'category'=>'Makanan','avg_price'=>15000,'prep_time'=>8, 'spicy_level'=>0],
            ['name'=>'Sate Ayam',    'category'=>'Makanan','avg_price'=>25000,'prep_time'=>15,'spicy_level'=>1],
            ['name'=>'Nasi Uduk',    'category'=>'Makanan','avg_price'=>15000,'prep_time'=>5, 'spicy_level'=>0],
            ['name'=>'Kwetiau Goreng','category'=>'Makanan','avg_price'=>22000,'prep_time'=>12,'spicy_level'=>1],
            ['name'=>'Burger',       'category'=>'Makanan','avg_price'=>25000,'prep_time'=>12,'spicy_level'=>0],
    ]);
}
}
