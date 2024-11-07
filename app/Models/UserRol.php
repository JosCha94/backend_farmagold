<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRol extends Model
{
    protected $table = 'usuarios_roles';

    protected $fillable = ['fk_Usuario', 'fk_Rol', 'estado', 'ruc'];
}
