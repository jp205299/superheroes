<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Superhéroes</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h1>Lista de Superhéroes</h1>
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary mb-3">+ Agregar</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nombre Héroe</th>
                <th>Nombre Real</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superheroes as $hero)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($hero->foto_url)
                        <img src="{{ $hero->foto_url }}" width="60" height="60"
                             style="object-fit:cover; border-radius:50%">
                    @else
                        Sin foto
                    @endif
                </td>
                <td>{{ $hero->nombre_heroe }}</td>
                <td>{{ $hero->nombre_real }}</td>
                <td>
                    <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Eliminar?')" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>