<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProdutoDetalhe;

class Produto extends Model
{
    protected $fillable = [
        'nome', 
        'descricao',
        'peso',
        'unidade_id'
    ];


    public function produtoDetalhe(){
        return $this->hasOne('App\Models\ProdutoDetalhe');
    }
}
