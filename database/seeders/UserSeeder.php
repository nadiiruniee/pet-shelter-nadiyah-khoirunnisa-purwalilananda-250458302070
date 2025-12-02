<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(array(
            array(
                'name' => 'xylie',
                'email' => 'xylelie@gmail.com',
                'password' => bcrypt('123456789'),
                'no_hp' => '628123456789',
                'role' => 'admin',
                'photo_profile' => null,
            ),
            array(
                'name' => 'freesia',
                'email' => 'freesia@gmail.com',
                'password' => bcrypt('123456789'),
                'no_hp' => '628123456789',
                'role' => 'user',
                'photo_profile' => null,
            )
        ));
    }
}
