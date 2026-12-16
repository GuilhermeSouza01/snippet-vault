<?php

use App\Models\User;

test('guests are redirected to login from protected routes', function (string $method, string $routeName) {
    $this->{$method}(route($routeName))->assertRedirect(route('login'));
})->with([
    'snippets index' => ['get', 'snippets.index'],
    'snippets create' => ['get', 'snippets.create'],
    'snippets store' => ['post', 'snippets.store'],
    'logout' => ['delete', 'logout'],
]);

test('authenticated users are redirected away from guest routes', function (string $method, string $routeName) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->{$method}(route($routeName))
        ->assertRedirect(route('snippets.index'));
})->with([
    'login form' => ['get', 'login'],
    'login submit' => ['post', 'login.store'],
    'register form' => ['get', 'register'],
    'register submit' => ['post', 'register.store'],
]);
