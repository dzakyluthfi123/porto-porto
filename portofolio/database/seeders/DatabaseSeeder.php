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
        // Admin User
        User::factory()->create([
            'name' => 'khafidz',
            'email' => 'khafidzdev@admin.com',
            'password' => bcrypt('admin'),
        ]);

        // Profile (only 1)
        \App\Models\Profile::factory()->create([
            'full_name' => 'khafidz',
            'email' => 'khafidzdev@admin.com',
            'cv_path' => 'dummy/cv.pdf',
        ]);

        // Other data
        \App\Models\Education::factory(2)->create();
        \App\Models\Experience::factory(3)->create();
        \App\Models\Certificate::factory(5)->create();
        \App\Models\Skill::factory(10)->create();
        
        \App\Models\Project::factory(18)->create();


    }
}
