<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado de Cuenta - {{ $client->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        .client-info { margin-bottom: 20px; }
        .client-info h3 { margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .summary { margin-top: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd; }
        .summary h3 { margin-top: 0; }
        .balance { font-size: 18px; font-weight: bold; color: {{ $statement->balance > 0 ? '#dc2626' : '#16a34a' }}; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Estado de Cuenta</h1>
        <p>Período: {{ $statement->period_start->format('d/m/Y') }} - {{ $statement->period_end->format('d/m/Y') }}</p>
        <p>Generado: {{ $statement->generated_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="client-info">
        <h3>Cliente: {{ $client->name }}</h3>
        @if($client->email)<p>Email: {{ $client->email }}</p>@endif
        @if($client->phone)<p>Teléfono: {{ $client->phone }}</p>@endif
    </div>

    <h3>Pedidos</h3>
    @if($orders->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ $order->description }}</td>
                        <td>{{ $order->status->label() }}</td>
                        <td class="text-right">${{ number_format($order->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Sin pedidos en este período.</p>
    @endif

    <h3>Pagos</h3>
    @if($payments->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Método</th>
                    <th>Referencia</th>
                    <th class="text-right">Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                        <td>{{ $payment->payment_method->label() }}</td>
                        <td>{{ $payment->reference ?? '-' }}</td>
                        <td class="text-right">${{ number_format($payment->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Sin pagos en este período.</p>
    @endif

    <div class="summary">
        <h3>Resumen</h3>
        <p>Total Pedidos: <strong>${{ number_format($statement->total_orders, 2) }}</strong></p>
        <p>Total Pagos: <strong>${{ number_format($statement->total_payments, 2) }}</strong></p>
        <p>Saldo: <span class="balance">${{ number_format($statement->balance, 2) }}</span></p>
    </div>

    <div class="footer">
        <p>NanCRM - Personal Shopper Management</p>
    </div>
</body>
</html>
