<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\categorias;

class producto extends Model
{
    //
     protected $fillable = [
        'Nombre',
        'Detalle',
        'Cantidad',
        'Valor',
        'Foto',
        'Estado',
        'categoria_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(categorias::class, 'categoria_id');
    }
}