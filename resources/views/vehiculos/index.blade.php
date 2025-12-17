<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Vehículos</title>
</head>
<body>

<h1>Listado de Vehículos</h1>

<a href="{{ route('vehiculos.create') }}">➕ Registrar vehículo</a>

@if (session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

@if ($vehiculos->isEmpty())
    <p>No hay vehículos registrados.</p>
@else
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
        <tr>
            <th>Placa</th>
            <th>Tipo</th>
            <th>Propietario</th>
            <th>Observaciones</th>
            <th>Ingreso</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($vehiculos as $vehiculo)
            <tr>
                <td>{{ $vehiculo->placa }}</td>
                <td>{{ $vehiculo->tipo }}</td>
                <td>{{ $vehiculo->propietario ?? '-' }}</td>
                <td>{{ $vehiculo->observaciones ?? '-' }}</td>
                <td>{{ $vehiculo->created_at }}</td>
                <td>
                    <a href="{{ route('vehiculos.edit', $vehiculo) }}">✏️ Editar</a>

                    @if (is_null($vehiculo->salida_at))
                        <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">🚗 Marcar salida</button>
                        </form>
                    @else
                        <strong>✔ Salió</strong>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

</body>
</html>
