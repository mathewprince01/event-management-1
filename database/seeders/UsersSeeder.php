<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('users')->insert([
            [
                'name' => 'mathew',
                'email' => 'mathew@gmail.com',
                'role' => 'Admin',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Organizer1',
                'email' => 'organizer1@gmail.com',
                'role' => 'Organizer',
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'Organizer2',
                'email' => 'organizer2@gmail.com',
                'role' => 'Organizer',
                'password' => bcrypt('password'),
            ],

            [
                'name' => 'Attendee1',
                'email' => 'attendee1@gmail.com',
                'role' => 'Attendee',
                'password' => bcrypt('password'),
            ],
        ]);
    }
}
