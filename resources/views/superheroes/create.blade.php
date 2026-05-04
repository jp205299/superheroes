<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Superhéroe</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h1>Registrar Superhéroe</h1>

    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nombre Héroe</label>
            <input type="text" name="nombre_heroe" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nombre Real</label>
            <input type="text" name="nombre_real" class="form-control" required>
        </div>

        <div class="form-group">
            <label>URL Fotografía</label>
            <input type="url" name="foto_url" class="form-control">
        </div>

        <div class="form-group">
            <label>Información</label>
            <textarea name="informacion" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>