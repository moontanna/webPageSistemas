
<h1>Administrar contenido SunGo</h1>

<a href="{{ route('administrador.contenido.create') }}">
    Agregar contenido
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sección</th>
            <th>Contenido</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Usuario</th>
        </tr>
    </thead>

    <tbody>
        @forelse($contenidos as $item)
            <tr>
                <td>{{ $item->id_contenido }}</td>
                <td>{{ $item->nombre_secciones }}</td>
                <td>{{ $item->contenido }}</td>
                <td>{{ $item->status ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $item->fecha_creacion }}</td>
                <td>{{ $item->usuario }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No hay contenidos registrados.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('administrador.dashboard') }}">Volver al panel</a>
