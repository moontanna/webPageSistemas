
<h1>Agregar contenido SunGo</h1>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('administrador.contenido.store') }}" method="POST">
    @csrf

    <label>Selecciona una sección:</label>

    <select name="id_seccion" required>
        <option value="">Selecciona una sección</option>

        @foreach($secciones as $seccion)
            <option value="{{ $seccion->id_secciones }}">
                {{ $seccion->nombre_secciones }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Contenido:</label>

    <textarea name="contenido" rows="8" cols="50" required></textarea>

    <br><br>

    <button type="submit">Guardar contenido</button>

    <a href="{{ route('administrador.contenido') }}">Cancelar</a>
</form>
