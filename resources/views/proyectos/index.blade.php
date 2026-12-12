<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis Proyectos</title>
</head>
<body>
    <h1>Mi aplicación TO-DO</h1>
    <h2>{{ $titulo }}</h2>
    <h2>{{ $descripcion }}</h2>
    <p>Total proyectos: {{ $proyectos->count() }} </p>
   <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Color</th>
                <th>Fecha de creación</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto->id }}</td>
                    <td>{{ $proyecto->nombre }}</td>
                    <td>{{ $proyecto->color }}</td>
                    <td>{{ $proyecto->created_at }}</td>
                    <td>{{ $proyecto->user->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
