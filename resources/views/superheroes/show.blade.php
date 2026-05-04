<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $superhero->nombre_heroe }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h1>{{ $superhero->nombre_heroe }}</h1>

    @if($superhero->foto_url)
        <img src="{{ $superhero->foto_url }}" width="200" height="200"
             style="object-fit:cover; border-radius:50%" class="mb-3">
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Nombre Héroe</th>
            <td>{{ $superhero->nombre_heroe }}</td>
        </tr>
        <tr>
            <th>Nombre Real</th>
            <td>{{ $superhero->nombre_real }}</td>
        </tr>
        <tr>
            <th>URL Fotografía</th>
            <td>{{ $superhero->foto_url ?? 'Sin fotografía' }}</td>
        </tr>
        <tr>
            <th>Información</th>
            <td>{{ $superhero->informacion ?? 'Sin información' }}</td>
        </tr>
    </table>

    <a href="{{ route('superheroes.edit', $superhero->id) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Volver</a>

</body>
</html>