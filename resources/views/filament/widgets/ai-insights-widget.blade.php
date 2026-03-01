<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            AI Insights
        </x-slot>

        <div class="space-y-4">
            @if($insights)
                <div class="prose dark:prose-invert max-w-none text-sm bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                    {!! nl2br(e($insights)) !!}
                </div>
            @else
                <p class="text-gray-500 text-sm">Haz clic en "Analizar" para obtener insights generados por AI.</p>
            @endif

            <x-filament::button wire:click="analyze" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="analyze">Analizar</span>
                <span wire:loading wire:target="analyze">Analizando...</span>
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
