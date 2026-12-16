<?php

use App\Models\Snippet;
use App\Models\User;

test('users only see their own snippets on the index', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();

    $alice->snippets()->create([
        'title' => 'Alice PHP snippet',
        'description' => 'Visible to Alice',
        'language' => 'php',
        'code' => '<?php echo "alice";',
    ]);

    $bob->snippets()->create([
        'title' => 'Bob secret snippet',
        'description' => 'Hidden from Alice',
        'language' => 'javascript',
        'code' => 'console.log("bob");',
    ]);

    $response = $this->actingAs($alice)->get(route('snippets.index'));

    $response->assertOk();
    $response->assertSee('Alice PHP snippet');
    $response->assertDontSee('Bob secret snippet');
});

test('index shows language counts for the authenticated user only', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();

    Snippet::factory()->for($alice)->php()->count(2)->create();
    Snippet::factory()->for($alice)->bash()->create();
    Snippet::factory()->for($bob)->php()->count(3)->create();

    $response = $this->actingAs($alice)->get(route('snippets.index'));

    $response->assertOk();
    $response->assertViewHas('counts', function ($counts) {
        return $counts->get('php') === 2
            && $counts->get('bash') === 1
            && $counts->get('javascript', 0) === 0
            && $counts->get('sql', 0) === 0
            && $counts->get('docker', 0) === 0;
    });
    $response->assertViewHas('total', 3);
    $response->assertSee('PHP');
    $response->assertSee('Bash');
});

test('new snippets show the novo badge and older snippets do not', function () {
    $user = User::factory()->create();

    $newSnippet = Snippet::factory()->for($user)->php()->create([
        'title' => 'Snippet novo',
        'created_at' => now()->subDays(2),
    ]);

    $oldSnippet = Snippet::factory()->for($user)->bash()->create([
        'title' => 'Snippet antigo',
        'created_at' => now()->subDays(8),
    ]);

    expect($newSnippet->is_new)->toBeTrue()
        ->and($oldSnippet->is_new)->toBeFalse();

    $response = $this->actingAs($user)->get(route('snippets.index'));

    $response->assertOk();
    $response->assertSee('Snippet novo');
    $response->assertSee('Snippet antigo');
    expect(substr_count($response->getContent(), 'NOVO'))->toBe(1);
});

test('language filter paginates and keeps the query string', function () {
    $user = User::factory()->create();

    Snippet::factory()->for($user)->php()->count(10)->create();
    Snippet::factory()->for($user)->bash()->create();

    $response = $this->actingAs($user)->get(route('snippets.index', ['language' => 'php']));

    $response->assertOk();
    $response->assertViewHas('selectedLanguage', 'php');
    $response->assertViewHas('snippets', function ($snippets) {
        $items = collect($snippets->items());

        return $snippets->total() === 10
            && $items->count() === 9
            && $items->every(fn (Snippet $snippet) => $snippet->language === 'php')
            && str_contains((string) $snippets->nextPageUrl(), 'language=php');
    });
});

test('invalid language filter is ignored', function () {
    $user = User::factory()->create();

    Snippet::factory()->for($user)->php()->create();
    Snippet::factory()->for($user)->bash()->create();

    $response = $this->actingAs($user)->get(route('snippets.index', ['language' => 'ruby']));

    $response->assertOk();
    $response->assertViewHas('selectedLanguage', null);
    $response->assertViewHas('total', 2);
});
