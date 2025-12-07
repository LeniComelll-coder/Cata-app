<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Discussion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DiscussionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menonaktifkan pemeriksaan foreign key sementara
        Schema::disableForeignKeyConstraints();


        Comment::truncate();
        Discussion::truncate();

        // Mengaktifkan kembali pemeriksaan foreign key
        Schema::enableForeignKeyConstraints();

        User::factory(10)->create();

        $users = User::all();

        //diskusi dummy
        for ($i = 0; $i < 10; $i++) {
            // Pilih user secara acak
            $user = $users->random();
            $image_url = 'https://placehold.co/600x400/252f3f/fff?text=Diskusi+' . Str::random(5);

            $discussion = Discussion::create([
                'user_id' => $user->id,
                'title' => 'Diskusi tentang ' . Str::random(10),
                'body' => 'Ini adalah konten diskusi dummy yang menarik. ' . Str::random(50),
                'image_url' => $image_url,
                'status' => 1,
            ]);

            for ($j = 0; $j < 5; $j++) {

                $comment_user = $users->random();

                Comment::create([
                    'discussion_id' => $discussion->id,
                    'user_id' => $comment_user->id,
                    'body' => 'Komentar yang sangat insightful. ' . Str::random(25),
                ]);
            }
        }
    }
}
