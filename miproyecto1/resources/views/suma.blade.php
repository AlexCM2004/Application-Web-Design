<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma simple</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            background-color: #f0f0f0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Calculadora - Suma Simple</h1>
    
    <form method="POST" action="{{ route('sumar') }}">
        @csrf
        
        <div class="form-group">
            <label for="numero1">Primer número:</label>
            <input type="number" name="numero1" id="numero1" step="any" value="{{ old('numero1') }}" required>
        </div>
        
        <div class="form-group">
            <label for="numero2">Segundo número:</label>
            <input type="number" name="numero2" id="numero2" step="any" value="{{ old('numero2') }}" required>
        </div>
        
        <button type="submit">Sumar</button>
    </form>
    
    @if(isset($resultado))
        <div class="resultado">
            <h2>Resultado: {{ $numero1 }} + {{ $numero2 }} = {{ $resultado }}</h2>
        </div>
    @endif
</body>
</html>