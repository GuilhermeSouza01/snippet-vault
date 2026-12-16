<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('registration screen can be rendered', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Criar conta');
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Maria Souza',
        'email' => 'maria@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('snippets.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'maria@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Maria Souza')
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration validates input', function (array $data, array $errors) {
    $response = $this->from(route('register'))->post(route('register.store'), $data);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors($errors);
    $response->assertSessionHasInput('name', $data['name'] ?? null);
    $this->assertGuest();
})->with([
    'name is required' => [
        ['name' => '', 'email' => 'new@example.com', 'password' => 'password123'],
        ['name'],
    ],
    'email is required' => [
        ['name' => 'Maria', 'email' => '', 'password' => 'password123'],
        ['email'],
    ],
    'email must be valid' => [
        ['name' => 'Maria', 'email' => 'not-an-email', 'password' => 'password123'],
        ['email'],
    ],
    'password is required' => [
        ['name' => 'Maria', 'email' => 'new@example.com', 'password' => ''],
        ['password'],
    ],
    'password must have at least 8 characters' => [
        ['name' => 'Maria', 'email' => 'new@example.com', 'password' => 'short'],
        ['password'],
    ],
]);

test('email must be unique', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->from(route('register'))->post(route('register.store'), [
        'name' => 'Maria',
        'email' => 'taken@example.com',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('register'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});
