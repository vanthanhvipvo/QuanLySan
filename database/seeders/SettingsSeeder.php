<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        DB::table('settings')->insert([
            ['key' => 'gio_mo_cua', 'value' => '06:00 - 22:00'],
            ['key' => 'hotline', 'value' => '0905 123 456'],
            ['key' => 'dia_chi', 'value' => '123 Nguyễn Văn Linh, Đà Nẵng'],
            ['key' => 'facebook', 'value' => 'https://facebook.com/tenpage'],
            ['key' => 'zalo', 'value' => 'https://zalo.me/0905123456'],
        ]);
    }
}
