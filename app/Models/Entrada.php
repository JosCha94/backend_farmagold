<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrada extends Model
{
    protected $table = 'entradas';

    protected $fillable = ['fk_Proveedor', 'precio_total', 'url_doc'];
}
