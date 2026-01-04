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
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $categories = collect(['Technology', 'Sports', 'Health', 'Business', 'Entertainment']);

        $categories->each(function ($categoryName) use ($user) {
            $category = \App\Models\Category::factory()->create([
                'name' => $categoryName,
                'slug' => \Illuminate\Support\Str::slug($categoryName),
            ]);

            \App\Models\Post::factory(3)->create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'image' => 'posts/' . \Illuminate\Support\Str::slug($categoryName) . '.jpg',
            ])->each(function ($post) {
                \App\Models\Comment::factory(2)->create([
                    'post_id' => $post->id,
                ]);
            });
        });
    }
}
