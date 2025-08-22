<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\ForumTopic;
use App\Models\User;

class PollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ambil user pertama (anggap moderator/admin)
        $user = User::first();

        // ambil salah satu topik forum (kalau belum ada, buat dummy)
        $topic = ForumTopic::first() ?? ForumTopic::create([
            'judul' => 'Contoh Topik dengan Polling',
            'slug' => 'contoh-topik-polling',
            'konten' => 'Ini contoh topik untuk menguji fitur polling.',
            'user_id' => $user->id ?? 1,
            'kategori_id' => 1,
            'last_activity' => now(),
        ]);

        // buat polling
        $poll = Poll::create([
            'topic_id' => $topic->id,
            'creator_id' => $user->id ?? 1,
            'pertanyaan' => 'Apakah kamu setuju forum ini menambahkan fitur polling?',
            'multiple_choice' => false,
            'anonymous_votes' => false,
            'ends_at' => now()->addDays(7),
        ]);

        // opsi polling
        $options = ['Ya, sangat setuju 👍', 'Setuju tapi perlu perbaikan 🤔', 'Tidak perlu 👎'];
        foreach ($options as $i => $opt) {
            PollOption::create([
                'poll_id' => $poll->id,
                'teks_opsi' => $opt,
                'urutan' => $i,
            ]);
        }
    }
}
