<?php

use App\Models\User;

test('blocked users cannot log in', function () {
    $user = User::factory()->create(['password' => 'password']);
    $user->forceFill(['is_blocked' => true])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a user blocked during the session is logged out', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $user->forceFill(['is_blocked' => true])->save();

    $this->get('/profile')->assertRedirect(route('login'));
    $this->assertGuest();
});

test('profile location is saved approximately', function () {
    $user = User::factory()->create(['phone' => '0933111222', 'address' => 'المزة']);

    $this->actingAs($user)->patch('/profile', [
        'full_name' => $user->full_name,
        'email' => $user->email,
        'phone' => '0933111222',
        'address' => 'المزة',
        'city' => 'دمشق',
        'latitude' => 33.503215,
        'longitude' => 36.254189,
    ])->assertSessionHasNoErrors();

    $user->refresh();
    expect($user->city)->toBe('دمشق')
        ->and($user->latitude)->toBe(33.503)
        ->and($user->longitude)->toBe(36.254);
});
