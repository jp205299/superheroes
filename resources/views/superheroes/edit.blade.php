<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Superhéroe</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h1>Editar: {{ $superhero->nombre_heroe }}</h1>

    <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nombre Héroe</label>
            <input type="text" name="nombre_heroe" class="form-control"
                   value="{{ $superhero->nombre_heroe }}" required>
        </div>

        <div class="form-group">
            <label>Nombre Real</label>
            <input type="text" name="nombre_real" class="form-control"
                   value="{{ $superhero->nombre_real }}" required>
        </div>

        <div class="form-group">
            <label>URL Fotografía</label>
            <input type="url" name="foto_url" class="form-control"
                   value="{{ $superhero->foto_url }}">
        </div>

        <div class="form-group">
            <label>Información</label>
            <textarea name="informacion" class="form-control" rows="4">{{ $superhero->informacion }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar</button>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>