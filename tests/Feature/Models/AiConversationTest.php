<?php

use App\Models\AiConversation;
use App\Models\User;

it('can be created with factory', function () {
    $conversation = AiConversation::factory()->create();

    expect($conversation)->toBeInstanceOf(AiConversation::class)
        ->and($conversation->exists)->toBeTrue();
});

it('casts messages to array', function () {
    $conversation = AiConversation::factory()->create([
        'messages' => [['role' => 'user', 'content' => 'Hello']],
    ]);

    $conversation->refresh();

    expect($conversation->messages)->toBeArray()
        ->and($conversation->messages[0]['content'])->toBe('Hello');
});

it('belongs to a user', function () {
    $user = User::factory()->create();
    $conversation = AiConversation::factory()->create(['user_id' => $user->id]);

    expect($conversation->user)->toBeInstanceOf(User::class)
        ->and($conversation->user->id)->toBe($user->id);
});

it('casts tokens used to integer', function () {
    $conversation = AiConversation::factory()->create(['tokens_used' => '150']);

    $conversation->refresh();

    expect($conversation->tokens_used)->toBeInt()
        ->and($conversation->tokens_used)->toBe(150);
});
