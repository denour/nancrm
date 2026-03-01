<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recordatorio de Saldo</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; padding: 30px;">
        <h2 style="color: #333;">Recordatorio de Saldo Pendiente</h2>
        <p>Hola <strong>{{ $clientName }}</strong>,</p>
        <p>Te recordamos que tienes un saldo pendiente de:</p>
        <p style="font-size: 24px; font-weight: bold; color: #dc2626; text-align: center;">${{ $balance }}</p>
        <p>Te agradecemos tu pronta atención.</p>
        <p>Saludos cordiales,<br>Tu Personal Shopper</p>
    </div>
</body>
</html>
