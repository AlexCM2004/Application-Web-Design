<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
</head>
<body>

    <h2>Agregar Producto</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label for="Nombre">Nombre del Producto:</label>
        <input type="text" name="Nombre" id="Nombre" required>

        <br>

        <label for="Precio">Precio:</label>
        <input type="number" name="Precio" id="Precio" step="0.01" min="0" required>

        <br>

        <label for="categoria_id">Categoría:</label>
        <select name="categoria_id" id="categoria_id">
            <option value="">-- Selecciona una categoría --</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->ID }}">
                    {{ $categoria->Nombre }}
                </option>
            @endforeach
        </select>

        <br>

        <button type="submit">Guardar</button>

    </form>

</body>
</html>