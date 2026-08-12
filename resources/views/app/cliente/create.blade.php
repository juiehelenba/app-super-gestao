@extends('app.layouts.basico')

@section('titulo', 'Cliente')

@section('conteudo')

<div class="conteudo-pagina">
    <div class="titulo-pagina-2">
    @if(isset($produto->id))
        <p>Editar Produto</p>
    @else
        <P>Criar Produto</p>
        @endif
    </div>

    <div class="menu">
        <ul>
            <li><a href="{{ route('cliente.index') }}">Voltar</a></li>
            <li><a href="">Consulta</a></li>
        </ul>

    </div>

    <div class="informacao-pagina">

        <div style="width: 30%; margin-left: auto; margin-right: auto;">
    @include('app.cliente._components.form_create_edit')   
        </div>

    </div>
</div>

@endsection