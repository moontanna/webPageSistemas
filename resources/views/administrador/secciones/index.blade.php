
<h1>Administrar secciones SunGo</h1>

<a href="{{ route('administrador.secciones.create') }}">
    Agregar sección
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre de sección</th>
            <th>Estado</th>
            <th>Fecha de creación</th>
            <th>Usuario</th>
        </tr>
    </thead>

    <tbody>
        @forelse($secciones as $seccion)
            <tr>
                <td>{{ $seccion->id_secciones }}</td>
                <td>{{ $seccion->nombre_secciones }}</td>
                <td>{{ $seccion->status ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $seccion->fecha_creacion }}</td>
                <td>{{ $seccion->usuario_creacion }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay secciones registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('administrador.dashboard') }}">Volver al panel</a>
