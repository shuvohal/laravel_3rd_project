<?php

namespace Database\Seeders;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       $admin = new Admin();
       $admin->name ='Admin';
       $admin->email ='admin@admin.com';
       $admin->password =bcrypt(12345678);
       $admin->save();
    }
}
