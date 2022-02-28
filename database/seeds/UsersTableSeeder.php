<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = \App\User::where('email', 'admin@live-technologies.net')->first();

        if(!isset($admin->id)){
            \DB::table('users')->insert([
                'user_name' => 'Administrator',
                'user_mobile_number' => '8801800000000',
                'email' => 'admin@live-technologies.net',
                'user_type' => 'administrator',
                'user_nid' => '110000000000',
                'user_status' => 'active',
                'password' => bcrypt('1234'),
            ]);
        }

        echo "\e[32mSeeding:\e[0m Admin Creation done.\r\n";

    }
}
