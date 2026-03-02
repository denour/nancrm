<?php

use App\Models\AiConversation;
use App\Models\User;
use Filament\Panel;

it('can be created with factory', function () {
    $user = User::factory()->create();

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->exists)->toBeTrue();
});

it('can access panel', function () {
    $user = User::factory()->create();
    $panel = app(Panel::class);

    expect($user->canAccessPanel($panel))->toBeTrue();
});

it('has ai conversations relationship', function () {
    $user = User::factory()->create();
    AiConversation::factory()->count(2)->create(['user_id' => $user->id]);

    expect($user->aiConversations)->toHaveCount(2)
        ->each->toBeInstanceOf(AiConversation::class);
});

it('hashes the password', function () {
    $user = User::factory()->create(['password' => 'plain-text-password']);

    expect($user->password)->not->toBe('plain-text-password');
});
