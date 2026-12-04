<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    protected $table = 'contenido';

    protected $primaryKey = 'id_contenido';

    public $timestamps = false;

    protected $fillable = [
        'id_seccion',
        'contenido',
        'status',
        'fecha_creacion',
        'usuario'
    ];
}
