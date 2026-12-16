<?php

use App\Models\User;

test('authenticated users can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user);
    $this->withSession(['custom_key' => 'custom_value']);

    $oldToken = session()->token();

    $response = $this->delete(route('logout'));

    $response->assertRedirect(route('login'));
    $response->assertSessionMissing('custom_key');
    $this->assertGuest();
    expect(session()->token())->not->toBe($oldToken);
});
