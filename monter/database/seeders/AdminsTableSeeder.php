<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admine;
use Illuminate\Support\Facades\Hash; 
class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     
       
        $admin = new Admine;
        $admin->nom = 'aya';
        $admin->role = 'admin';
        $admin->telephone = '98746737';
        $admin->email = 'admin@gmail.com';
       $admin->mot_de_passe = Hash::make('123456');
        $admin->status = 1;
        $admin->save();
    }
}
