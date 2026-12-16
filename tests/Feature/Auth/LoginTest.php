<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

test('login screen can be rendered', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Entrar')
        ->assertSee('Lembrar de mim');
});

test('users can log in', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('snippets.index'));
    $this->assertAuthenticatedAs($user);
});

test('users are redirected to the intended url after login', function () {
    $user = User::factory()->create();

    $this->withSession(['url.intended' => route('snippets.create')]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('snippets.create'));
    $this->assertAuthenticatedAs($user);
});

test('users can choose to be remembered', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
        'remember' => '1',
    ]);

    $response->assertRedirect(route('snippets.index'));
    $response->assertCookie(Auth::guard('web')->getRecallerName());
    $this->assertAuthenticatedAs($user);
});

test('login does not apply password strength rules', function () {
    $user = User::factory()->create([
        'password' => Hash::make('123'),
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => '123',
    ]);

    $response->assertRedirect(route('snippets.index'));
    $this->assertAuthenticatedAs($user);
});

test('invalid credentials do not authenticate', function () {
    $user = User::factory()->create();

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');
    $response->assertSessionHasInput('email', $user->email);
    $this->assertGuest();
});

test('login validates input', function (array $data, array $errors) {
    $response = $this->from(route('login'))->post(route('login.store'), $data);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors($errors);
    $this->assertGuest();
})->with([
    'email is required' => [
        ['email' => '', 'password' => 'password'],
        ['email'],
    ],
    'email must be valid' => [
        ['email' => 'not-an-email', 'password' => 'password'],
        ['email'],
    ],
    'password is required' => [
        ['email' => 'user@example.com', 'password' => ''],
        ['password'],
    ],
]);

test('login is throttled after six attempts', function () {
    $user = User::factory()->create();

    foreach (range(1, 6) as $attempt) {
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertStatus(302);
    }

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertStatus(429);

    $this->assertGuest();
});
