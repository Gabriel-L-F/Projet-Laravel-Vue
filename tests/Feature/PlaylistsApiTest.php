<?php

use App\Models\Track;
use App\Models\User;
use Illuminate\Support\Str;

test('playlists endpoint requires a valid API key', function () {
    $this->getJson(route('api.playlists.index'))
        ->assertUnauthorized()
        ->assertJson(['message' => 'Unauthenticated.']);

    $this->withHeader('x-api-key', 'invalid-key')
        ->getJson(route('api.playlists.index'))
        ->assertUnauthorized();
});

test('API key returns only its users playlists and tracks', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $apiKey = $user->apiKeys()->create([
        'uuid' => (string) Str::uuid(),
        'name' => 'Playlist client',
        'key' => Str::random(64),
    ]);

    $track = Track::factory()->create();
    $playlist = $user->playlists()->create([
        'uuid' => 'ply-'.Str::uuid(),
        'title' => 'Favorites',
    ]);
    $playlist->tracks()->attach($track);

    $otherUser->playlists()->create([
        'uuid' => 'ply-'.Str::uuid(),
        'title' => 'Private playlist',
    ]);

    $this->withHeader('x-api-key', $apiKey->key)
        ->getJson(route('api.playlists.index'))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.uuid', $playlist->uuid)
        ->assertJsonPath('0.title', 'Favorites')
        ->assertJsonPath('0.tracks.0.uuid', $track->uuid);
});
