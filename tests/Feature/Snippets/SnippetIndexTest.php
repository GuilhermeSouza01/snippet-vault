<?php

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
