<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Item;


class Fornecedor extends Model
{
    use SoftDeletes;

    protected $fillable =[
        'nome',
        'site',
        'uf',
        'email'
    ];
    
    protected $table = 'fornecedores';

    public function produtos(){
        return $this->hasMany('App\Models\Item', 'fornecedor_id', 'id');
    }
}