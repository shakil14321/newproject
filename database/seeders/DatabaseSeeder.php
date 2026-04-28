<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Blog\Domain\Models\Blog;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Blog::factory(10)->create();

        Blog::factory()->create([
            'name' => 'Test Blog',
            'email' => 'test@example.com',
        ]);
    }
}
