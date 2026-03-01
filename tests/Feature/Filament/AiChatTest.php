<?php

use App\Filament\Pages\AiChat;
use App\Models\User;
use Illuminate\Support\Facades\Http;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the AI chat page', function () {
    $this->get(AiChat::getUrl())
        ->assertSuccessful();
});

it('starts with no messages', function () {
    livewire(AiChat::class)
        ->assertSet('messages', []);
});

it('can send a message and receive a response', function () {
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [['message' => ['content' => 'Hola, soy tu asistente']]],
            'usage' => ['total_tokens' => 50],
        ]),
    ]);

    livewire(AiChat::class)
        ->set('userMessage', 'Hola')
        ->call('sendMessage')
        ->assertSet('userMessage', '');
});

it('can clear the chat', function () {
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [['message' => ['content' => 'Response']]],
            'usage' => ['total_tokens' => 10],
        ]),
    ]);

    livewire(AiChat::class)
        ->set('userMessage', 'Test')
        ->call('sendMessage')
        ->call('clearChat')
        ->assertSet('messages', [])
        ->assertSet('userMessage', '');
});
