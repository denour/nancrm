<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización de Pedido</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; padding: 30px;">
        <h2 style="color: #333;">Actualización de tu Pedido</h2>
        <p>Hola <strong>{{ $clientName }}</strong>,</p>
        <p>Tu pedido <strong>"{{ $orderDescription }}"</strong> ha cambiado de estado:</p>
        <p style="font-size: 18px; font-weight: bold; text-align: center; padding: 10px; background: #f0f9ff; border-radius: 4px;">
            {{ $orderStatus }}
        </p>
        <p><strong>Total del pedido:</strong> ${{ $orderTotal }}</p>
        <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
        <p>Saludos,<br>Tu Personal Shopper</p>
    </div>
</body>
</html>
