<?php

namespace Database\Seeders;

use App\Models\Agreement;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@blog.test',
        ])->assignRole('super_admin');

        User::factory()->create([
            'name' => 'Editör',
            'email' => 'editor@blog.test',
        ])->assignRole('editor');

        User::factory()->create([
            'name' => 'Moderatör',
            'email' => 'moderator@blog.test',
        ])->assignRole('moderator');

        User::factory()->create([
            'name' => 'Test Kullanıcı',
            'email' => 'user@blog.test',
        ]);

        User::factory(5)->create();

        $users = User::all();
        $categories = Category::factory(6)->create();

        $posts = Post::factory(30)
            ->recycle($users)
            ->recycle($categories)
            ->create();

        Comment::factory(80)
            ->recycle($users)
            ->recycle($posts)
            ->create();

        Agreement::factory()->create(['title' => 'Kullanım Koşulları']);
        Agreement::factory()->create(['title' => 'Gizlilik Politikası']);
    }
}
