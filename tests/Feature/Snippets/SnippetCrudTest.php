<?php

use App\Models\Snippet;
use App\Models\User;

test('users can create snippets', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('snippets.store'), [
        'title' => 'Ordenando coleção',
        'description' => 'Ordena os itens e devolve um array.',
        'language' => 'php',
        'code' => 'return collect([3, 1, 2])->sort()->values()->all();',
    ]);

    $response->assertRedirect(route('snippets.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('snippets', [
        'user_id' => $user->id,
        'title' => 'Ordenando coleção',
        'description' => 'Ordena os itens e devolve um array.',
        'language' => 'php',
        'code' => 'return collect([3, 1, 2])->sort()->values()->all();',
    ]);

    $this->actingAs($user)
        ->get(route('snippets.index'))
        ->assertSee('Ordenando coleção');
});

test('owners can view their snippet details', function () {
    $user = User::factory()->create();
    $snippet = Snippet::factory()->for($user)->php()->create([
        'title' => 'Snippet em destaque',
        'description' => 'Descrição do snippet',
        'code' => 'echo "olá mundo";',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.show', $snippet));

    $response->assertOk();
    $response->assertSee('Snippet em destaque');
    $response->assertSee('Descrição do snippet');
    $response->assertSee('echo &quot;olá mundo&quot;', false);
    $response->assertSee('Copiar');
    $response->assertSee('copyButton', false);
    $response->assertSee('Editar');
    $response->assertSee('Excluir snippet?');
    $response->assertSee('action="'.route('snippets.destroy', $snippet).'"', false);
    $response->assertSee('name="_method"', false);
});

test('owners can open the edit form with current values', function () {
    $user = User::factory()->create();
    $snippet = Snippet::factory()->for($user)->bash()->create([
        'title' => 'Título original',
        'description' => 'Descrição original',
        'code' => 'echo "original"',
    ]);

    $response = $this->actingAs($user)->get(route('snippets.edit', $snippet));

    $response->assertOk();
    $response->assertSee('Editar snippet');
    $response->assertSee('Título original');
    $response->assertSee('Descrição original');
    $response->assertSee('echo &quot;original&quot;', false);
    $response->assertSee('Salvar alterações');
});

test('owners can update snippets', function () {
    $user = User::factory()->create();
    $snippet = Snippet::factory()->for($user)->php()->create([
        'title' => 'Título original',
    ]);

    $response = $this->actingAs($user)->put(route('snippets.update', $snippet), [
        'title' => 'Título atualizado',
        'description' => null,
        'language' => 'javascript',
        'code' => 'console.log("atualizado");',
    ]);

    $response->assertRedirect(route('snippets.show', $snippet));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('snippets', [
        'id' => $snippet->id,
        'user_id' => $user->id,
        'title' => 'Título atualizado',
        'description' => null,
        'language' => 'javascript',
        'code' => 'console.log("atualizado");',
    ]);
});

test('owners can delete snippets', function () {
    $user = User::factory()->create();
    $snippet = Snippet::factory()->for($user)->php()->create([
        'title' => 'Snippet para excluir',
    ]);

    $response = $this->actingAs($user)->delete(route('snippets.destroy', $snippet));

    $response->assertRedirect(route('snippets.index'));
    $response->assertSessionHas('success');

    $this->assertSoftDeleted('snippets', [
        'id' => $snippet->id,
    ]);

    $this->actingAs($user)
        ->get(route('snippets.index'))
        ->assertOk()
        ->assertDontSee('Snippet para excluir');

    $this->actingAs($user)
        ->get(route('snippets.show', $snippet))
        ->assertNotFound();
});
