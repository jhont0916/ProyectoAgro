<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Respuesta AgroCatatumbo</title>
</head>
<body>
    <h2>Hola {{ $contacto->names }},</h2>

    <p>Gracias por contactarnos. Aquí está nuestra respuesta a tu mensaje:</p>

    <blockquote>
        {{ $contacto->respuesta }}
    </blockquote>

    <p>Si necesitas más ayuda, no dudes en escribirnos.</p>

    <p>Saludos,<br>Equipo AgroCatatumbo</p>
</body>
</html>
