<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura Agrocatatumbo</title>
    <link rel="stylesheet" href="{{ public_path('assets/factura.css') }}" type="text/css">
</head>
<body>
    <div class="header">
        <img src="{{ public_path('assets/Jhon Agro 1.png') }}" class="logo">
        <div class="empresa">
            <h1>Agrocatatumbo</h1>
            <p>NIT: 900.123.456-7</p>
            <p>Ocaña - Norte de Santander</p>
        </div>
        <div class="factura-info">
            <h2>Factura de Venta</h2>
            <p><strong>Factura N°:</strong> {{ $id }}</p>
            <p><strong>Fecha:</strong> {{ $fecha }}</p>
            <p><strong>Cliente:</strong> {{ $cliente }}</p>
        </div>
    </div>

    <table class="factura">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $det)
        <tr>
            <td>{{ optional($det->producto)->nombre ?? 'Producto no disponible' }}</td>
            <td>${{ number_format($det->precio_unitario, 0, ',', '.') }}</td>
            <td>{{ $det->cantidad }}</td>
            <td>${{ number_format($det->subtotal ?? ($det->cantidad*$det->precio_unitario), 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="resaltado">TOTAL</td>
            <td class="resaltado">${{ number_format($total, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>


    <div class="footer">
        <p>Gracias por su compra</p>
        <p>www.agrocatatumbo.com</p>
    </div>
</body>
</html>
