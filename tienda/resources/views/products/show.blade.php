<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
</head>
<body>

    <h2>Lista de Productos</h2>

    <a href="{{ route('products.index') }}">
        <button>Volver al Formulario</button>
    </a>

    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->Nombre }}</td>
                    <td>{{ $producto->Precio }}</td>
                    <td>{{ $producto->categoria->Nombre }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>