<?php

namespace App\Filament\Pages;

use App\Services\AiService;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AiChat extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?string $navigationLabel = 'Chat AI';

    protected static ?string $title = 'Asistente AI';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationGroup = 'AI';

    protected static string $view = 'filament.pages.ai-chat';

    /** @var array<int, array{role: string, content: string}> */
    public array $messages = [];

    public string $userMessage = '';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('userMessage')
                    ->label('Mensaje')
                    ->placeholder('Escribe tu pregunta...')
                    ->rows(2)
                    ->required(),
            ]);
    }

    public function sendMessage(): void
    {
        if (empty($this->userMessage)) {
            return;
        }

        $this->messages[] = ['role' => 'user', 'content' => $this->userMessage];

        try {
            $service = new AiService;
            $result = $service->chat($this->messages, auth()->user());

            $this->messages[] = ['role' => 'assistant', 'content' => $result['content']];
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error al comunicarse con la AI')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        $this->userMessage = '';
    }

    public function clearChat(): void
    {
        $this->messages = [];
        $this->userMessage = '';
    }
}
