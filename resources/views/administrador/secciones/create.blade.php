
<h1>Agregar sección SunGo</h1>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('administrador.secciones.store') }}" method="POST">
    @csrf

    <label>Nombre de la sección:</label>

    <input
        type="text"
        name="nombre_secciones"
        maxlength="150"
        required
    >

    <br><br>

    <button type="submit">Guardar sección</button>

    <a href="{{ route('administrador.secciones') }}">Cancelar</a>
</form>
