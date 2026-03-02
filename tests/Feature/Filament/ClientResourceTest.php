<?php

use App\Filament\Resources\ClientResource;
use App\Filament\Resources\ClientResource\Pages\CreateClient;
use App\Filament\Resources\ClientResource\Pages\EditClient;
use App\Filament\Resources\ClientResource\Pages\ListClients;
use App\Models\Client;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the list page', function () {
    $this->get(ClientResource::getUrl('index'))
        ->assertSuccessful();
});

it('can list clients', function () {
    $clients = Client::factory()->count(3)->create();

    livewire(ListClients::class)
        ->assertCanSeeTableRecords($clients);
});

it('can search clients by name', function () {
    $client = Client::factory()->create(['name' => 'María García']);
    Client::factory()->create(['name' => 'Juan López']);

    livewire(ListClients::class)
        ->searchTable('María')
        ->assertCanSeeTableRecords([$client]);
});

it('can render the create page', function () {
    $this->get(ClientResource::getUrl('create'))
        ->assertSuccessful();
});

it('can create a client', function () {
    livewire(CreateClient::class)
        ->fillForm([
            'name' => 'Nuevo Cliente',
            'email' => 'nuevo@test.com',
            'phone' => '5512345678',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Client::class, [
        'name' => 'Nuevo Cliente',
        'email' => 'nuevo@test.com',
    ]);
});

it('can render the edit page', function () {
    $client = Client::factory()->create();

    $this->get(ClientResource::getUrl('edit', ['record' => $client]))
        ->assertSuccessful();
});

it('can update a client', function () {
    $client = Client::factory()->create(['phone' => null]);

    livewire(EditClient::class, ['record' => $client->getRouteKey()])
        ->fillForm([
            'name' => 'Nombre Actualizado',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Client::class, [
        'id' => $client->id,
        'name' => 'Nombre Actualizado',
    ]);
});

it('can trigger whatsapp action on client', function () {
    $client = Client::factory()->create(['phone' => '5512345678']);

    livewire(ListClients::class)
        ->assertTableActionVisible('whatsapp', $client);
});

it('can trigger generate statement action on client', function () {
    $client = Client::factory()->create();

    livewire(ListClients::class)
        ->callTableAction('generateStatement', $client, data: [
            'period_start' => now()->startOfMonth()->toDateString(),
            'period_end' => now()->toDateString(),
        ])
        ->assertNotified();
});

it('can sort clients by balance', function () {
    Client::factory()->count(3)->create();

    livewire(ListClients::class)
        ->sortTable('balance')
        ->assertSuccessful();
});

it('requires name when creating a client', function () {
    livewire(CreateClient::class)
        ->fillForm([
            'name' => '',
        ])
        ->call('create')
        ->assertHasFormErrors(['name' => 'required']);
});
