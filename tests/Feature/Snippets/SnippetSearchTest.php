<?php

use App\Models\Snippet;
use App\Models\Tag;
use App\Models\User;

test('search matches the snippet title', function () {
    $user = User::factory()->create();

    $matching = Snippet::factory()->for($user)->php()->create([
        'title' => 'Eloquent withCount',
        'description' => 'Counts related models',
    ]);
    $other = Snippet::factory()->for($user)->php()->create([
        'title' => 'Blade components',
        'description' => 'Reusable UI pieces',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.index', ['search' => 'withcount']));

    $response->assertOk();
    $response->assertSee($matching->title);
    $response->assertDontSee($other->title);
    $response->assertViewHas('search', 'withcount');
});

test('search matches the snippet description', function () {
    $user = User::factory()->create();

    $matching = Snippet::factory()->for($user)->php()->create([
        'title' => 'Eager loading',
        'description' => 'Counts related models without extra queries',
    ]);
    $other = Snippet::factory()->for($user)->php()->create([
        'title' => 'Table rendering',
        'description' => 'Renders a table',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.index', ['search' => 'related models']));

    $response->assertOk();
    $response->assertSee($matching->title);
    $response->assertDontSee($other->title);
});

test('search matches snippets by tag name', function () {
    $user = User::factory()->create();

    $tag = Tag::factory()->for($user)->create(['name' => 'laravel']);

    $matching = Snippet::factory()->for($user)->php()->create([
        'title' => 'Tagged snippet',
        'description' => 'Has one tag attached',
    ]);
    $matching->tags()->attach($tag);

    $other = Snippet::factory()->for($user)->php()->create([
        'title' => 'Untagged snippet',
        'description' => 'Has no tags',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.index', ['search' => 'laravel']));

    $response->assertOk();
    $response->assertSee($matching->title);
    $response->assertDontSee($other->title);
});

test('search matches the snippet language', function () {
    $user = User::factory()->create();

    $matching = Snippet::factory()->for($user)->docker()->create([
        'title' => 'Container cleanup',
        'description' => 'Prunes unused resources',
    ]);
    $other = Snippet::factory()->for($user)->php()->create([
        'title' => 'Query builder',
        'description' => 'Builds a query',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.index', ['search' => 'Docker']));

    $response->assertOk();
    $response->assertSee($matching->title);
    $response->assertDontSee($other->title);
});

test('search combines with the language filter', function () {
    $user = User::factory()->create();

    $matching = Snippet::factory()->for($user)->php()->create([
        'title' => 'Cache tags',
        'description' => 'PHP cache example',
    ]);
    $wrongLanguage = Snippet::factory()->for($user)->bash()->create([
        'title' => 'Cache jobs',
        'description' => 'Bash cache example',
    ]);
    $wrongTitle = Snippet::factory()->for($user)->php()->create([
        'title' => 'Queue jobs',
        'description' => 'PHP queue example',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.index', [
        'language' => 'php',
        'search' => 'cache',
    ]));

    $response->assertOk();
    $response->assertSee($matching->title);
    $response->assertDontSee($wrongLanguage->title);
    $response->assertDontSee($wrongTitle->title);
});

test('search does not leak snippets from other users', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();

    $aliceSnippet = Snippet::factory()->for($alice)->php()->create([
        'title' => 'Cache driver',
        'description' => 'Alice snippet',
    ]);
    Snippet::factory()->for($bob)->php()->create([
        'title' => 'Cache driver secret',
        'description' => 'Bob snippet',
    ]);

    $response = $this->actingAs($alice)->get(route('snippets.index', ['search' => 'cache']));

    $response->assertOk();
    $response->assertSee($aliceSnippet->title);
    $response->assertDontSee('Cache driver secret');
});

test('blank search is ignored', function () {
    $user = User::factory()->create();

    Snippet::factory()->for($user)->php()->create();

    $response = $this->actingAs($user)->get(route('snippets.index', ['search' => '   ']));

    $response->assertOk();
    $response->assertViewHas('search', null);
    $response->assertViewHas('total', 1);
});
