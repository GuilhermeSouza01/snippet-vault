<?php

use App\Models\Snippet;
use App\Models\User;

test('snippet creation validates input', function (array $overrides, string $field) {
    $user = User::factory()->create();

    $data = array_merge([
        'title' => 'Snippet válido',
        'description' => 'Descrição válida',
        'language' => 'php',
        'code' => 'echo "ok";',
    ], $overrides);

    $response = $this->actingAs($user)
        ->from(route('snippets.create'))
        ->post(route('snippets.store'), $data);

    $response->assertRedirect(route('snippets.create'));
    $response->assertSessionHasErrors($field);
    $this->assertDatabaseCount('snippets', 0);
})->with([
    'title is required' => [['title' => ''], 'title'],
    'title must be a string' => [['title' => ['invalido']], 'title'],
    'title may not exceed 255 characters' => [['title' => str_repeat('a', 256)], 'title'],
    'description must be a string' => [['description' => ['invalido']], 'description'],
    'description may not exceed 255 characters' => [['description' => str_repeat('a', 256)], 'description'],
    'language is required' => [['language' => ''], 'language'],
    'language must be supported' => [['language' => 'ruby'], 'language'],
    'code is required' => [['code' => ''], 'code'],
]);

test('snippet update validates input', function (array $overrides, string $field) {
    $user = User::factory()->create();
    $snippet = Snippet::factory()->for($user)->php()->create([
        'title' => 'Título original',
        'description' => 'Descrição original',
        'code' => 'echo "original";',
    ]);

    $data = array_merge([
        'title' => 'Título válido',
        'description' => 'Descrição válida',
        'language' => 'php',
        'code' => 'echo "válido";',
    ], $overrides);

    $response = $this->actingAs($user)
        ->from(route('snippets.edit', $snippet))
        ->put(route('snippets.update', $snippet), $data);

    $response->assertRedirect(route('snippets.edit', $snippet));
    $response->assertSessionHasErrors($field);
    $this->assertDatabaseHas('snippets', [
        'id' => $snippet->id,
        'title' => 'Título original',
        'description' => 'Descrição original',
        'language' => 'php',
        'code' => 'echo "original";',
    ]);
})->with([
    'title is required' => [['title' => ''], 'title'],
    'title must be a string' => [['title' => ['invalido']], 'title'],
    'title may not exceed 255 characters' => [['title' => str_repeat('a', 256)], 'title'],
    'description must be a string' => [['description' => ['invalido']], 'description'],
    'description may not exceed 255 characters' => [['description' => str_repeat('a', 256)], 'description'],
    'language is required' => [['language' => ''], 'language'],
    'language must be supported' => [['language' => 'ruby'], 'language'],
    'code is required' => [['code' => ''], 'code'],
]);
