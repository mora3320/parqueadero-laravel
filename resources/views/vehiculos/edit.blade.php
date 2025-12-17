<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vehículo</title>
</head>
<body>

<h1>Editar Vehículo</h1>

@if ($errors->any())
    <ul style="color: red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Placa:</label><br>
    <input type="text" name="placa" value="{{ $vehiculo->placa }}" required><br><br>

    <label>Tipo:</label><br>
    <select name="tipo" required>
        <option value="Carro" {{ $vehiculo->tipo == 'Carro' ? 'selected' : '' }}>Carro</option>
        <option value="Moto" {{ $vehiculo->tipo == 'Moto' ? 'selected' : '' }}>Moto</option>
        <option value="Camioneta" {{ $vehiculo->tipo == 'Camioneta' ? 'selected' : '' }}>Camioneta</option>
    </select><br><br>

    <label>Propietario:</label><br>
    <input type="text" name="propietario" value="{{ $vehiculo->propietario }}"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones">{{ $vehiculo->observaciones }}</textarea><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('vehiculos.index') }}">⬅ Volver</a>

</body>
</html>
