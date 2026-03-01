<?php

namespace App\Services;

use App\Models\AiConversation;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class AiService
{
    protected string $apiKey;

    protected string $model;

    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key', '') ?? '';
        $this->model = config('services.openai.model', 'gpt-4o-mini') ?? 'gpt-4o-mini';
        $this->baseUrl = config('services.openai.base_url', 'https://api.openai.com/v1') ?? 'https://api.openai.com/v1';
    }

    public function chat(array $messages, ?User $user = null): array
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/chat/completions", [
            'model' => $this->model,
            'messages' => $messages,
        ]);

        $data = $response->json();
        $content = $data['choices'][0]['message']['content'] ?? '';
        $tokensUsed = $data['usage']['total_tokens'] ?? 0;

        if ($user) {
            $this->saveConversation($user, $messages, $content, $tokensUsed);
        }

        return [
            'content' => $content,
            'tokens_used' => $tokensUsed,
        ];
    }

    public function generateCollectionMessage(Client $client): string
    {
        $balance = number_format($client->balance, 2);
        $messages = [
            ['role' => 'system', 'content' => 'Eres un asistente de personal shopper. Genera mensajes amables y profesionales en español para cobro a clientes.'],
            ['role' => 'user', 'content' => "Genera un mensaje de cobro amable para {$client->name} con saldo pendiente de \${$balance}. El mensaje debe ser corto y directo para WhatsApp."],
        ];

        $response = $this->chat($messages);

        return $response['content'];
    }

    public function generateOrderDescription(array $items): string
    {
        $itemsList = collect($items)->map(fn ($item) => "{$item['name']} x{$item['quantity']}")->implode(', ');

        $messages = [
            ['role' => 'system', 'content' => 'Eres un asistente de personal shopper. Genera descripciones atractivas de pedidos en español.'],
            ['role' => 'user', 'content' => "Genera una descripción atractiva para un pedido con estos artículos: {$itemsList}"],
        ];

        $response = $this->chat($messages);

        return $response['content'];
    }

    public function analyzeClientData(array $stats): string
    {
        $messages = [
            ['role' => 'system', 'content' => 'Eres un analista de datos para un negocio de personal shopper. Analiza datos y da insights accionables en español.'],
            ['role' => 'user', 'content' => 'Analiza estos datos del negocio y da insights: '.json_encode($stats)],
        ];

        $response = $this->chat($messages);

        return $response['content'];
    }

    protected function saveConversation(User $user, array $messages, string $response, int $tokensUsed): AiConversation
    {
        $allMessages = array_merge($messages, [
            ['role' => 'assistant', 'content' => $response],
        ]);

        return AiConversation::create([
            'user_id' => $user->id,
            'title' => substr($messages[count($messages) - 1]['content'] ?? 'Conversación', 0, 100),
            'messages' => $allMessages,
            'model' => $this->model,
            'tokens_used' => $tokensUsed,
        ]);
    }
}
