<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\User;
use App\Models\Discussion;

class CommentSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $discussions = Discussion::all();

        foreach ($discussions as $discussion) {
            $comment = Comment::create([
                'discussion_id' => $discussion->id,
                'user_id' => $users->random()->id,
                'content' => 'Komentar utama untuk diskusi #' . $discussion->id,
                'parent_id' => null,
            ]);

            Comment::create([
                'discussion_id' => $discussion->id,
                'user_id' => $users->random()->id,
                'content' => 'Reply untuk komentar #' . $comment->id,
                'parent_id' => $comment->id,
            ]);
        }
    }
}
