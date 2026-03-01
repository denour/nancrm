<?php

namespace App\Services;

use App\Models\AccountStatement;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AccountStatementService
{
    public function generate(Client $client, string $periodStart, string $periodEnd): AccountStatement
    {
        $orders = $client->orders()
            ->whereBetween('order_date', [$periodStart, $periodEnd])
            ->get();

        $payments = $client->payments()
            ->whereBetween('payment_date', [$periodStart, $periodEnd])
            ->get();

        $totalOrders = $orders->sum('total');
        $totalPayments = $payments->sum('amount');
        $balance = $totalOrders - $totalPayments;

        $statement = AccountStatement::create([
            'client_id' => $client->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'total_orders' => $totalOrders,
            'total_payments' => $totalPayments,
            'balance' => $balance,
            'generated_at' => now(),
        ]);

        $pdfPath = $this->generatePdf($statement, $client, $orders, $payments);
        $statement->update(['pdf_path' => $pdfPath]);

        return $statement->fresh();
    }

    protected function generatePdf(
        AccountStatement $statement,
        Client $client,
        $orders,
        $payments,
    ): string {
        $pdf = Pdf::loadView('pdf.account-statement', [
            'statement' => $statement,
            'client' => $client,
            'orders' => $orders,
            'payments' => $payments,
        ]);

        $filename = "statements/{$client->id}/estado-cuenta-{$statement->id}.pdf";
        Storage::put($filename, $pdf->output());

        return $filename;
    }
}
