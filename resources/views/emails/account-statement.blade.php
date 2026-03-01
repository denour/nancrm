<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado de Cuenta</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; padding: 30px;">
        <h2 style="color: #333;">Estado de Cuenta</h2>
        <p>Hola <strong>{{ $clientName }}</strong>,</p>
        <p>Adjunto encontrarás tu estado de cuenta correspondiente al período:</p>
        <p style="text-align: center; font-weight: bold;">{{ $periodStart }} - {{ $periodEnd }}</p>
        <p>Tu saldo actual es: <strong style="color: #dc2626;">${{ $balance }}</strong></p>
        <p>Si tienes alguna duda, contáctanos.</p>
        <p>Saludos,<br>Tu Personal Shopper</p>
    </div>
</body>
</html>
