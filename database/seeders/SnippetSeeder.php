<?php

namespace Database\Seeders;

use App\Models\Snippet;
use App\Models\User;
use Illuminate\Database\Seeder;

class SnippetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        foreach (range(1, 10) as $i) {
            Snippet::create([
                'user_id' => $user->id,
                'title' => "Snippet de exemplo {$i}",
                'description' => "Descrição do snippet {$i}",
                'language' => ['php', 'javascript', 'sql', 'bash', 'docker'][$i % 5],
                'code' => "// Código de exemplo {$i}",
            ]);
        }
    }
}
