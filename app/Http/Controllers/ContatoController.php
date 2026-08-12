<?php

namespace App\Http\Controllers;
use App\Models\SiteContato;
use App\Models\MotivoContato;

use Illuminate\Http\Request;

class ContatoController extends Controller
{
    public function contato(Request $request) 
    {
       
        $motivo_contatos = MotivoContato::all();

        return view('site.contato', ['titulo' => 'Contato (teste)', 'motivo_contatos' => $motivo_contatos]);
    }

    public function salvar(Request $request){

        $regras = [
            'nome' => 'required|min:3|max:40|unique:site_contatos',
            'telefone' => 'required',
            'email' => 'email',
            'motivo_contatos_id' => 'required',
            'mensagem' => 'required|max:2000'
        ];

        $feedback = [
            'nome.required' => ' O campo nome precisa ser preenchido',
            'nome.min' => 'O campo nome precisa ter, no mínimo, 3 caracteres',
            'nome.max' => 'O campo nome precisa ter, no máximo, 40 caracteres',
            'nome.unique' => 'O campo nome precisa ser único',
            'telefone.required' => 'O campo telefone é obrigatório',
            'email.email' => 'O campo email é obrigatório',
            'motivo_contatos_id.required' => 'O campo Motivo Contato é obrigatório',
            'mensagem.required' => 'O campo Mensagem é obrigatório',
            'mensagem.max' => 'A mensagem deve ter, no máximo, 2000 caracteres'
        ];
        
       $request->validate($regras, $feedback);

       SiteContato::create($request->all());
       return redirect()->route('site.index');
    }
}
