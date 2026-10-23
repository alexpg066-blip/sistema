<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class empleado extends Model
{
    protected $fillable = [
        'Nombres',
        'PrimerApel',
        'SegundoApel',
        'Correo',
        'Foto',
        'Role',
    ];
}
