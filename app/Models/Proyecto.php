<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Scope;
use PhpParser\Node\Expr\Cast\Void_;


class Proyecto extends Model
{
    //

    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'color',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class);
    }

    protected function avance(): Attribute
    {
        return Attribute::make(
            get: function () {
                $total = $this->tareas_count;
                $completadas = $this->tareas_completadas_count;

                if ($total === 0) {
                    return 0;
                }
                return round(($completadas / $total) * 100);
            }
        );
    }

    protected function estado(): Attribute
    {
        return Attribute::make(
            get: function () {
                $total = $this->tareas_count;
                $completadas = $this->tareas_completadas_count;

               if ($total === 0){
                    return 'Sin tareas';
                } elseif ($completadas === $total) {
                    return 'Completado';
                } elseif ($completadas === 0) {
                    return 'Pendientes';
                } else {
                    return 'En progreso';
               }
            }
        );
    }

    #[Scope]
    protected function conIndicadores(Builder $query): void
    {
        $query->withCount([
            'tareas',

            'tareas as tareas_pendientes_count' => function ($query) {
                $query->where('completada', false);
            },

            'tareas as tareas_completadas_count' => function ($query) {
                $query->where('completada', true);
            },
        ]);
    }

    #[Scope]
    protected function conTareasPendientes(Builder $query): void
    {
        $query->whereHas('tareas', function ($query) {
            $query->where('completada', false);
        });
    }


}
