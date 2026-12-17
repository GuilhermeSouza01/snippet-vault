<?php

use App\Models\Snippet;
use App\Models\User;

test('user b is forbidden from accessing user a snippets', function (string $method, string $routeName, array $data) {
    $alice = User::factory()->create();
    $bob = User::factory()->create();
    $snippet = Snippet::factory()->for($alice)->php()->create([
        'title' => 'Snippet da Alice',
        'description' => 'Conteúdo privado',
        'code' => 'echo "alice";',
    ]);

    $response = $this->actingAs($bob)->{$method}(route($routeName, $snippet), $data);

    $response->assertForbidden();

    $this->assertDatabaseHas('snippets', [
        'id' => $snippet->id,
        'user_id' => $alice->id,
        'title' => 'Snippet da Alice',
        'description' => 'Conteúdo privado',
        'language' => 'php',
        'code' => 'echo "alice";',
        'deleted_at' => null,
    ]);
})->with([
    'show' => ['get', 'snippets.show', []],
    'edit' => ['get', 'snippets.edit', []],
    'update' => ['put', 'snippets.update', [
        'title' => 'Snippet hackeado',
        'description' => null,
        'language' => 'bash',
        'code' => 'rm -rf /',
    ]],
    'destroy' => ['delete', 'snippets.destroy', []],
]);
