<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class LoginController extends Controller
{
    public function index($erro = null){

        $mensagemErro = '';
    
        if($erro == 1){
            $mensagemErro = 'Usuário e/ou senha não existem';
        }

        if($erro == 2){
            $mensagemErro = 'Necessário login para acessar a página';
        }
    
        return view('site.login', [
            'titulo' => 'Login',
            'erro' => $mensagemErro
        ]);
    }

    public function autenticar(Request $request){
        // return 'CHEGAMOS ATE AQUI';

        //REGRAS DE VALIDAÇÃO

        $regras = [
            'usuario' => 'email',
            'senha' => 'required'
        ];

        //MENSAGENS DE FEEDBACK DE VALIDAÇÃO
        $feedback = [
            'usuario.email' => 'O campo usuário (e-mail) é obrigatório',
            'senha.required' => 'O campo senha é obrigatório'
        ];

        $request->validate($regras, $feedback);

        $email = $request->get('usuario');
        $password = $request->get('senha');

        //INICIAR O MODEL USER

        $user = new User();

        $usuario = $user->where('email', $email)
        ->where('password', $password)
        ->get()
        ->first();

        if(isset($usuario->name)){
            session_start();
            $_SESSION['nome'] = $usuario->name;
            $_SESSION['email'] = $usuario->email;

            // dd($_SESSION);
            return redirect()->route('app.home');
        } else {
            return redirect()->route('site.login', ['erro' => 1]);
        }

    }

    public function sair() {
         session_destroy();

         return redirect()->route('site.index');
    }
}
