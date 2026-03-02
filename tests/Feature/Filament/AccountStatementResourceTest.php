<?php

use App\Filament\Resources\AccountStatementResource;
use App\Filament\Resources\AccountStatementResource\Pages\ListAccountStatements;
use App\Models\AccountStatement;
use App\Models\Client;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the list page', function () {
    $this->get(AccountStatementResource::getUrl('index'))
        ->assertSuccessful();
});

it('can list account statements', function () {
    $statements = AccountStatement::factory()
        ->count(3)
        ->create();

    livewire(ListAccountStatements::class)
        ->assertCanSeeTableRecords($statements);
});

it('can search statements by client name', function () {
    $client = Client::factory()->create(['name' => 'Unique Client Name']);
    $matchingStatement = AccountStatement::factory()->create(['client_id' => $client->id]);
    $otherStatement = AccountStatement::factory()->create();

    livewire(ListAccountStatements::class)
        ->searchTable('Unique Client Name')
        ->assertCanSeeTableRecords([$matchingStatement])
        ->assertCanNotSeeTableRecords([$otherStatement]);
});

it('can filter by client', function () {
    $client = Client::factory()->create();
    $matchingStatement = AccountStatement::factory()->create(['client_id' => $client->id]);
    $otherStatement = AccountStatement::factory()->create();

    livewire(ListAccountStatements::class)
        ->filterTable('client_id', $client->id)
        ->assertCanSeeTableRecords([$matchingStatement])
        ->assertCanNotSeeTableRecords([$otherStatement]);
});

it('cannot create account statements', function () {
    expect(AccountStatementResource::canCreate())->toBeFalse();
});

it('shows download action when pdf_path exists', function () {
    $statement = AccountStatement::factory()->create([
        'pdf_path' => 'statements/test.pdf',
    ]);

    livewire(ListAccountStatements::class)
        ->assertTableActionVisible('download', $statement);
});

it('hides download action when pdf_path is null', function () {
    $statement = AccountStatement::factory()->create([
        'pdf_path' => null,
    ]);

    livewire(ListAccountStatements::class)
        ->assertTableActionHidden('download', $statement);
});
