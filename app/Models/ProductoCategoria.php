<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoCategoria extends Model
{
    protected $table = 'categorias_productos';

    protected $fillable = ['fk_Categoria', 'fk_Producto', 'estado', 'created_at', 'updated_at'];
}
