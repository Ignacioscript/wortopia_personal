<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $postList = include database_path('seeders/data/dummy_posts.php');

        $userIds = User::pluck('id')->toArray();

        foreach ($postList as &$post) {
            $post['user_id'] = $userIds[array_rand($userIds)];

            $post['created_at'] = now();
            $post['updated_at'] = now();
        }

        DB::table('posts')->insert($postList);
    }
}
