<?php

use App\Models\User;
use Illuminate\Support\Str;

test('users can create rename and delete their API keys', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'Music app'])
        ->assertRedirect(route('api-keys.index'));

    $apiKey = $user->apiKeys()->firstOrFail();

    expect($apiKey->uuid)->not->toBeEmpty()
        ->and($apiKey->key)->toHaveLength(64)
        ->and($apiKey->name)->toBe('Music app');

    $this->actingAs($user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Playlist client'])
        ->assertRedirect(route('api-keys.index'));

    expect($apiKey->fresh()->name)->toBe('Playlist client');

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    $this->assertDatabaseMissing('api_keys', ['id' => $apiKey->id]);
});

test('users cannot update or delete another users API key', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $apiKey = $otherUser->apiKeys()->create([
        'uuid' => (string) Str::uuid(),
        'name' => 'Private key',
        'key' => Str::random(64),
    ]);

    $this->actingAs($user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Stolen'])
        ->assertNotFound();

    $this->actingAs($user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertNotFound();

    $this->assertDatabaseHas('api_keys', [
        'id' => $apiKey->id,
        'name' => 'Private key',
    ]);
});

test('API key names are required', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('api-keys.store'), ['name' => ''])
        ->assertSessionHasErrors('name');
});
