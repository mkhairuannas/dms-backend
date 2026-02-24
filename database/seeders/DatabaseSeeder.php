<?php

namespace Database\Seeders;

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
        $this->call([
            RolePermissionSeeder::class,
            DepartmentSeeder::class,
            DocumentCategorySeeder::class,
            UserSeeder::class,
        ]);
  
    // Create some users so the documents have "owners"
        \App\Models\User::factory(200)->create();
        $this->call([DocumentSeeder::class]);    
    }
}
