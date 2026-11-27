<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
  protected $table = 'secciones';

    protected $primaryKey = 'id_secciones';

    public $timestamps = false;

    protected $fillable = [
        'nombre_secciones',
        'status',
        'fecha_creacion',
        'usuario_creacion'
    ];   
}
