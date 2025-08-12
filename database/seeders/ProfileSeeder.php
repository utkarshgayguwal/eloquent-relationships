<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Profile::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        Profile::factory()->count(10)->create();
    }
}
