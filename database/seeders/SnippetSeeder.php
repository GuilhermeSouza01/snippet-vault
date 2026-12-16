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

        foreach (array_keys(Snippet::LANGUAGES) as $language) {
            Snippet::factory()
                ->for($user)
                ->{$language}()
                ->count(2)
                ->create();
        }
    }
}
