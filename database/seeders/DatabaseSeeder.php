<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'email' => 'msharia92@gmail.com',
            'password' => bcrypt('123'),
            'type'=>'developer',
            'status'=>1,
        ]);
        // \App\Models\User::factory(10)->create();
    }
}
