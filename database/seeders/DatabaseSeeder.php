<?php
namespace Database\Seeders;
use App\Models\{Category,User}; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run():void { User::updateOrCreate(['email'=>'owner@bernice.local'],['name'=>'Bernice Owner','password'=>Hash::make('password')]); foreach(['Cement & Aggregates','Paint & Hardware','Tools & Equipment','Other Supplies'] as $name) Category::firstOrCreate(['name'=>$name]); } }
