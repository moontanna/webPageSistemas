<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
  protected $table= 'producto';
   protected $primaryKey = 'id';

    public $timestamps = false;  
    
    protected $fillable = [
        'id_categoria',
        'nombre',
        'descripcion',
        'id_imagen',
        'fecha_registro',
        'fecha_actualizacion',
        'usuario',
        'precio',
        'cantidad_disponible'
    ];
}
