<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Collection;

class BalanceService
{
    public function getClientBalance(Client $client): float
    {
        return $client->balance;
    }

    public function getClientsWithPendingBalance(): Collection
    {
        return Client::query()
            ->where('is_active', true)
            ->get()
            ->filter(fn (Client $client) => $client->balance > 0);
    }

    public function getOverdueClients(float $minimumBalance = 0): Collection
    {
        return $this->getClientsWithPendingBalance()
            ->filter(fn (Client $client) => $client->balance > $minimumBalance);
    }

    public function getTotalPendingBalance(): float
    {
        return Client::query()
            ->where('is_active', true)
            ->get()
            ->sum(fn (Client $client) => max(0, $client->balance));
    }
}
