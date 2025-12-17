<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Vehículo</title>
</head>
<body>

<h1>Registrar Vehículo</h1>

@if ($errors->any())
    <ul style="color: red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('vehiculos.store') }}" method="POST">
    @csrf

    <label>Placa:</label><br>
    <input type="text" name="placa" required><br><br>

    <label>Tipo:</label><br>
    <select name="tipo" required>
        <option value="">Seleccione</option>
        <option value="Carro">Carro</option>
        <option value="Moto">Moto</option>
        <option value="Camioneta">Camioneta</option>
    </select><br><br>

    <label>Propietario (opcional):</label><br>
    <input type="text" name="propietario"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones"></textarea><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="{{ route('vehiculos.index') }}">⬅ Volver</a>

</body>
</html>
