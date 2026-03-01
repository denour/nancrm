<x-filament-panels::page>
    <div class="space-y-4">
        {{-- Messages Area --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 min-h-[400px] max-h-[500px] overflow-y-auto">
            @forelse($messages as $message)
                <div class="mb-4 flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[80%] rounded-lg p-3 {{ $message['role'] === 'user' ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100' }}">
                        <p class="text-xs font-semibold mb-1">
                            {{ $message['role'] === 'user' ? 'Tú' : 'AI Asistente' }}
                        </p>
                        <div class="text-sm whitespace-pre-wrap">{{ $message['content'] }}</div>
                    </div>
                </div>
            @empty
                <div class="flex items-center justify-center h-full text-gray-400">
                    <div class="text-center">
                        <x-heroicon-o-cpu-chip class="w-12 h-12 mx-auto mb-2" />
                        <p>Envía un mensaje para iniciar la conversación</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Input Area --}}
        <form wire:submit="sendMessage" class="flex gap-2">
            <div class="flex-1">
                {{ $this->form }}
            </div>
            <div class="flex flex-col gap-2">
                <x-filament::button type="submit" wire:loading.attr="disabled">
                    Enviar
                </x-filament::button>
                <x-filament::button color="gray" wire:click="clearChat" type="button">
                    Limpiar
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
