<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $proyecto->nombre }}</title>
</head>
<body>

<h1>{{ $proyecto->nombre }}</h1>

<a href="{{ route('proyectos.index') }}">
    Volver a proyectos
</a>

<h2>Información del proyecto</h2>

<p>Propietario: {{ $proyecto->user->name }}</p>

<p>Color: {{ $proyecto->color }}</p>

<p>Estado: {{ $proyecto->estado }}</p>

<p>Avance: {{ $proyecto->avance }} %</p>
<progress value="{{ $proyecto->avance }}" max="100">
    {{ $proyecto->avance }} %
</progress>

<p>Total de tareas: {{ $proyecto->tareas_count }}</p>

<p>Pendientes: {{ $proyecto->tareas_pendientes_count }}</p>

<p>Completadas: {{ $proyecto->tareas_completadas_count }}</p>

<h2>Tareas del proyecto</h2>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Prioridad</th>
        <th>Estado</th>
    </tr>
    </thead>

    <tbody>
    @forelse ($proyecto->tareas as $tarea)
        <tr>
            <td>{{ $tarea->id }}</td>

            <td>{{ $tarea->titulo }}</td>

            <td>{{ $tarea->prioridad }}</td>

            <td>
                {{ $tarea->completada ? 'Completada' : 'Pendiente' }}
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">
                Este proyecto no tiene tareas.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

</body>
</html>
