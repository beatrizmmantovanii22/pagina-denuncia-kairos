<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denuncia extends Model
{
    protected $fillable = [
        'identidade',
        'nome',
        'email',
        'telefone',
        'unidade',
        'perfil',
        'categorias',
        'outra_categoria',
        'descricao',
    ];
}