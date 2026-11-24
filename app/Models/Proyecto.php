<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proyecto extends Model
{
    //

    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'color',
    ];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tareas():HasMany
    {
        return $this->hasMany(Tarea::class);
    }

}
