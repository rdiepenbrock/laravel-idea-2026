<?php

use App\Models\Idea;
use App\Models\User;

it('shows the initial idea state', function () {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->assertValue('title', $idea->title)
        ->assertValue('description', $idea->description)
        ->assertValue('status', $idea->status->value);
});

it('can edit an existing idea', function () {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->fill('title', 'Test Idea')
        ->click('@button-status-completed')
        ->fill('description', 'This is a test idea')
        ->fill('@new-link-input', 'https://laracasts.com')
        ->click('@add-link-button')
        ->fill('@new-step-input', 'new step 1')
        ->click('@add-step-button')
        ->fill('@new-step-input', 'new step 2')
        ->click('@add-step-button')
        ->click('Update')
        ->assertRoute('idea.show', [$idea]);

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Test Idea',
        'status' => 'completed',
        'description' => 'This is a test idea',
        'links' => [$idea->links[0], 'https://laracasts.com'],
    ])->and($idea->steps)->toHaveCount(2);
});
