<?php

use App\Filament\Resources\MessageTemplateResource;
use App\Filament\Resources\MessageTemplateResource\Pages\CreateMessageTemplate;
use App\Filament\Resources\MessageTemplateResource\Pages\EditMessageTemplate;
use App\Filament\Resources\MessageTemplateResource\Pages\ListMessageTemplates;
use App\Models\MessageTemplate;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render the list page', function () {
    $this->get(MessageTemplateResource::getUrl('index'))
        ->assertSuccessful();
});

it('can list message templates', function () {
    $templates = MessageTemplate::factory()
        ->count(3)
        ->create();

    livewire(ListMessageTemplates::class)
        ->assertCanSeeTableRecords($templates);
});

it('can render the create page', function () {
    $this->get(MessageTemplateResource::getUrl('create'))
        ->assertSuccessful();
});

it('can create a whatsapp template', function () {
    livewire(CreateMessageTemplate::class)
        ->fillForm([
            'name' => 'Welcome WhatsApp',
            'type' => 'whatsapp',
            'body' => 'Hello, welcome to our service!',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('message_templates', [
        'name' => 'Welcome WhatsApp',
        'type' => 'whatsapp',
    ]);
});

it('can create an email template', function () {
    livewire(CreateMessageTemplate::class)
        ->fillForm([
            'name' => 'Welcome Email',
            'type' => 'email',
            'subject' => 'Welcome!',
            'body' => 'Hello, welcome to our service!',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('message_templates', [
        'name' => 'Welcome Email',
        'type' => 'email',
    ]);
});

it('can render the edit page', function () {
    $template = MessageTemplate::factory()->create();

    $this->get(MessageTemplateResource::getUrl('edit', ['record' => $template]))
        ->assertSuccessful();
});

it('can update a template', function () {
    $template = MessageTemplate::factory()->create();

    livewire(EditMessageTemplate::class, ['record' => $template->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Template',
            'body' => 'Updated body content',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('message_templates', [
        'id' => $template->id,
        'name' => 'Updated Template',
    ]);
});

it('requires name and body to create', function () {
    livewire(CreateMessageTemplate::class)
        ->fillForm([
            'name' => null,
            'body' => null,
        ])
        ->call('create')
        ->assertHasFormErrors([
            'name' => 'required',
            'body' => 'required',
        ]);
});

it('can filter by type', function () {
    $whatsappTemplate = MessageTemplate::factory()->whatsapp()->create();
    $emailTemplate = MessageTemplate::factory()->email()->create();

    livewire(ListMessageTemplates::class)
        ->filterTable('type', 'whatsapp')
        ->assertCanSeeTableRecords([$whatsappTemplate])
        ->assertCanNotSeeTableRecords([$emailTemplate]);
});

it('can search by name', function () {
    $matchingTemplate = MessageTemplate::factory()->create(['name' => 'Unique Template Name']);
    $otherTemplate = MessageTemplate::factory()->create(['name' => 'Other Template']);

    livewire(ListMessageTemplates::class)
        ->searchTable('Unique Template Name')
        ->assertCanSeeTableRecords([$matchingTemplate])
        ->assertCanNotSeeTableRecords([$otherTemplate]);
});

it('can delete template from edit page', function () {
    $template = MessageTemplate::factory()->create();

    livewire(EditMessageTemplate::class, ['record' => $template->getRouteKey()])
        ->callAction('delete');

    $this->assertModelMissing($template);
});
