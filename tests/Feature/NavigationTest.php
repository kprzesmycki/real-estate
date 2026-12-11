<?php

use App\Models\User;

dataset('sections', ['/listings', '/searches', '/duplicates', '/sources']);

test('guests are redirected to the login page', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with('sections');

test('authenticated users can open each section', function (string $uri) {
    $this->actingAs(User::factory()->create())->get($uri)->assertOk();
})->with('sections');
