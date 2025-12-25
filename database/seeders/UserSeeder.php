<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        User::firstOrCreate([
            'name'=> 'khaled alqady',
            'email' => 'khaled@alqady.com',
            'password' => Hash::make('password'),
            'phone_number' => '0544996091' 
        ]);

        DB::table('users')->insert([
            'name'=> 'asser alqady',
            'email' => 'asser@alqady.com',
            'password' => Hash::make('password'),
            'phone_number' => '0544996092' 
        ]);

         DB::table('users')->insert([
            'name'=> 'hamza alqady',
            'email' => 'hamza@alqady.com',
            'password' => Hash::make('password'),
            'phone_number' => '0544996093' 
        ]);
    }
}
