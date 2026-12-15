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

    @if($proyectos->count() > 1)
        <p>Tienes varios proyectos</p>
    @elseif($proyectos->count() === 1)
        <p>Tienes un proyecto</p>
    @else
        <p>No tienes proyectos</p>

    @endif

    <p>{{ $descripcion }}</p>

    @if($proyectos->isNotEmpty())
        <p>Existen proyectos</p>
    @else
        <p>No existen proyectos</p>

    @endif

    <p>Total proyectos: {{ $proyectos->count() }} </p>
   <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Color</th>
                <th>Fecha de creación</th>
                <th>Usuario</th>
                <th>Tareas</th>
                <th>Estado</th>
                <th>Estados tipo</th>
                <th>Pendientes</th>
                <th>Completadas</th>
                <th>Avance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto->id }}</td>
                    <td>
                        <a href="{{ route('proyectos.show', $proyecto) }}">
                            {{ $proyecto->nombre }}
                        </a>
                    </td>
                    <td>{{ $proyecto->color }}</td>
                    <td>{{ $proyecto->created_at }}</td>
                    <td>{{ $proyecto->user->name }}</td>
                    <td>{{ $proyecto->tareas_count}}</td>
                    <td>{{ $proyecto->tareas_count > 0 ? 'Con tareas': 'Sin tareas' }}</td>
                    <td>{{ $proyecto->estado }}</td>
                    <td>{{ $proyecto->tareas_pendientes_count }}</td>
                    <td>{{ $proyecto->tareas_completadas_count }}</td>
                    <td>{{$proyecto->avance}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">No hay proyectos disponibles</td>
                </tr>
            @endforelse

        </tbody>
    </table>
</body>
</html>
