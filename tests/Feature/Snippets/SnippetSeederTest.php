<?php

use App\Models\Snippet;
use Database\Seeders\SnippetSeeder;

test('snippet seeder creates ten snippets across the five languages', function () {
    $this->seed(SnippetSeeder::class);

    expect(Snippet::count())->toBe(10)
        ->and(Snippet::query()->distinct()->pluck('language')->sort()->values()->all())
        ->toBe(collect(array_keys(Snippet::LANGUAGES))->sort()->values()->all());
});
