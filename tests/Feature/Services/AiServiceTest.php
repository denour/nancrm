<?php

use App\Models\AiConversation;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->service = new AiService;
});

function fakeOpenAiResponse(string $content = 'AI response', int $tokens = 150): void
{
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [
                ['message' => ['content' => $content]],
            ],
            'usage' => ['total_tokens' => $tokens],
        ]),
    ]);
}

// Zero
it('returns empty content when API returns empty', function () {
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [['message' => ['content' => '']]],
            'usage' => ['total_tokens' => 0],
        ]),
    ]);

    $result = $this->service->chat([
        ['role' => 'user', 'content' => 'Hola'],
    ]);

    expect($result['content'])->toBe('')
        ->and($result['tokens_used'])->toBe(0);
});

// One
it('sends chat message and returns response', function () {
    fakeOpenAiResponse('Hola, soy tu asistente');

    $result = $this->service->chat([
        ['role' => 'user', 'content' => 'Hola'],
    ]);

    expect($result['content'])->toBe('Hola, soy tu asistente')
        ->and($result['tokens_used'])->toBe(150);

    Http::assertSentCount(1);
});

it('saves conversation when user is provided', function () {
    fakeOpenAiResponse('Respuesta guardada');

    $user = User::factory()->create();

    $this->service->chat(
        [['role' => 'user', 'content' => 'Test']],
        $user,
    );

    expect(AiConversation::count())->toBe(1)
        ->and(AiConversation::first()->user_id)->toBe($user->id);
});

// Interface
it('generates collection message for client', function () {
    fakeOpenAiResponse('Hola María, te recuerdo tu saldo de $500.00');

    $client = Client::factory()->create(['name' => 'María']);
    Order::factory()->create(['client_id' => $client->id, 'total' => 500]);

    $message = $this->service->generateCollectionMessage($client);

    expect($message)->toBe('Hola María, te recuerdo tu saldo de $500.00');
    Http::assertSentCount(1);
});

it('generates order description from items', function () {
    fakeOpenAiResponse('Elegante conjunto de zapatos deportivos y bolso de diseñador.');

    $items = [
        ['name' => 'Zapatos', 'quantity' => 1, 'price' => 200],
        ['name' => 'Bolso', 'quantity' => 1, 'price' => 300],
    ];

    $description = $this->service->generateOrderDescription($items);

    expect($description)->toContain('zapatos');
    Http::assertSentCount(1);
});

it('analyzes client data and returns insights', function () {
    fakeOpenAiResponse('Los datos muestran un crecimiento del 15% mensual.');

    $stats = ['total_clients' => 50, 'monthly_revenue' => 15000];

    $analysis = $this->service->analyzeClientData($stats);

    expect($analysis)->toContain('crecimiento');
    Http::assertSentCount(1);
});

// Boundaries
it('does not save conversation when no user provided', function () {
    fakeOpenAiResponse();

    $this->service->chat([['role' => 'user', 'content' => 'Test']]);

    expect(AiConversation::count())->toBe(0);
});

it('sends correct headers to OpenAI', function () {
    fakeOpenAiResponse();

    $this->service->chat([['role' => 'user', 'content' => 'Test']]);

    Http::assertSent(function ($request) {
        return str_contains($request->header('Authorization')[0] ?? '', 'Bearer')
            && $request->header('Content-Type')[0] === 'application/json';
    });
});
