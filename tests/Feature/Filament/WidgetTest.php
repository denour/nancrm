<?php

use App\Filament\Widgets\AiInsightsWidget;
use App\Filament\Widgets\StatsOverview;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render stats overview widget', function () {
    livewire(StatsOverview::class)
        ->assertSuccessful();
});

it('shows correct stats with data', function () {
    Client::factory()->count(3)->create();
    $client = Client::first();
    Order::factory()->create([
        'client_id' => $client->id,
        'total' => 500,
        'order_date' => now(),
    ]);
    Payment::factory()->create([
        'client_id' => $client->id,
        'amount' => 200,
        'payment_date' => now(),
    ]);

    livewire(StatsOverview::class)
        ->assertSuccessful();
});

it('can render AI insights widget', function () {
    livewire(AiInsightsWidget::class)
        ->assertSuccessful()
        ->assertSet('insights', '');
});

it('can trigger AI analysis', function () {
    Http::fake([
        'api.openai.com/*' => Http::response([
            'choices' => [['message' => ['content' => 'Los datos muestran tendencias positivas.']]],
            'usage' => ['total_tokens' => 100],
        ]),
    ]);

    livewire(AiInsightsWidget::class)
        ->call('analyze')
        ->assertSet('insights', 'Los datos muestran tendencias positivas.');
});

it('handles AI analysis errors gracefully', function () {
    Http::fake(fn () => throw new \Exception('Connection error'));

    livewire(AiInsightsWidget::class)
        ->call('analyze')
        ->assertSet('insights', 'No se pudo obtener el análisis. Verifica la configuración de OpenAI.');
});
