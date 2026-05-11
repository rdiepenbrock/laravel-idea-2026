<?php

use App\Models\User;

it('logs in a user', function () {
    $user = User::factory()->create(['password' => 'p@ssword123!']);

    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'p@ssword123!')
        ->click('@signin-button')
        ->assertRoute('idea.index');

    $this->assertAuthenticated();
});

it('logs out a user', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/')
        ->click('Log Out');

    $this->assertGuest();
});
