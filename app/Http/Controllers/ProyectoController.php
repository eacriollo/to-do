<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    //

    public function index()
    {
        $titulo = 'Mis proyectos';
        $descripcion = 'Sistema de administración de proyectos y tareas';

        $proyectos = Proyecto::with('user')
            ->conIndicadores()
            ->OrderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();


        return view('proyectos.index', compact(
            'titulo',
            'descripcion',
            'proyectos'
            ));
    }

    public function total()
    {
        $total = Proyecto::count();

        return response()->json(['total' => $total]);
    }

    public function recientes()
    {
        $proyectos = Proyecto::orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return response()->json($proyectos);
    }

    public function show(Proyecto $proyecto)
    {

        return response()->json($proyecto);
    }

    public function tareas(Proyecto $proyecto)
    {

        $tareas = $proyecto->tareas()->get();

        return response()->json($tareas);
    }
}

