<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    DB::table('organizers')->insert([
        [
            'user_id' => 2,
            'name' => 'Event King',
        ],
        [
            'user_id' => 3,
            'name' => 'Star Events',
        ],
    ]);
    }
}
