<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura</title>
    <link rel="stylesheet" href="{{ public_path('assets/factura.css') }}" type="text/css">
</head>
<body>
    <div class="header">
        <img src="{{ public_path('assets/Jhon Agro 1.png') }}" class="logo" alt="Logo Agrocatatumbo">
        <div class="empresa">
            <h1>Agrocatatumbo</h1>
            <p>NIT: 900.123.456-7</p>
            <p>Ocaña - Norte de Santander</p>
        </div>
        <div class="factura-info">
            <h2>Factura de Compra</h2>
            <p><strong>Fecha:</strong> {{ $fecha ?? now()->format('d/m/Y') }}</p>
            <p><strong>Cliente:</strong> {{ $cliente ?? 'Cliente no definido' }}</p>
        </div>
    </div>

    <table class="factura">
        <thead>
            <tr>
                <th>ID Producto</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $suma_total = 0; @endphp
            @forelse($detalles as $detalle)
                @php 
                    $total_detalle = $detalle->precio_unitario * $detalle->cantidad;
                    $suma_total += $total_detalle;
                @endphp
                <tr>
                    <td>{{ $detalle->producto->id ?? 'N/A' }}</td>
                    <td>{{ $detalle->producto->nombre ?? 'Producto no definido' }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                    <td>${{ number_format($total_detalle, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No hay productos en la factura</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="resaltado">TOTAL</td>
                <td class="resaltado">${{ number_format($total ?? $suma_total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Gracias por su compra</p>
        <p>www.agrocatatumbo.com</p>
    </div>
</body>
</html>
