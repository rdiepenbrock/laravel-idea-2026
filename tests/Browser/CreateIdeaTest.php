<?php

use App\Models\User;

it('can create a new idea', function () {
    $this->actingAs($user = User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Test Idea')
        ->click('@button-status-completed')
        ->fill('description', 'This is a test idea')
        ->fill('@new-link-input', 'https://laracasts.com')
        ->click('@add-link-button')
        ->fill('@new-link-input', 'https://laravel.com')
        ->click('@add-link-button')
        ->fill('@new-step-input', 'new step')
        ->click('@add-step-button')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Test Idea',
        'status' => 'completed',
        'description' => 'This is a test idea',
        'links' => ['https://laracasts.com', 'https://laravel.com'],
    ])->and($idea->steps)->toHaveCount(1);

});
