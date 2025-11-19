<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;

class ParticipantsTableSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Steven Edmund',
                'email' => 'steven@example.com',
                'wish' => 'Semoga acara berjalan lancar 🎄',
                'picked' => false,
            ],
            [
                'name' => 'Ryan Kelio',
                'email' => 'ryan@example.com',
                'wish' => 'Dapat hadiah yang seru! 🎁',
                'picked' => false,
            ],
            [
                'name' => 'Melisa Grace',
                'email' => 'melisa@example.com',
                'wish' => 'Semoga tahun baru penuh berkat ✨',
                'picked' => false,
            ],
            [
                'name' => 'Johanes S',
                'email' => 'johanes@example.com',
                'wish' => 'Semoga makin sukses 🙏',
                'picked' => false,
            ],
            [
                'name' => 'Debora Nathania',
                'email' => 'debora@example.com',
                'wish' => 'Semoga dapat hadiah favoritku 😆',
                'picked' => false,
            ],
            [
                'name' => 'Angeline',
                'email' => 'angeline@example.com',
                'wish' => 'Semoga semua sehat dan bahagia ❤️',
                'picked' => false,
            ],
        ];

        foreach ($data as $d) {
            Participant::create($d);
        }
    }
}
