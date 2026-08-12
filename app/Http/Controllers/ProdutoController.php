<?php

namespace App\Http\Controllers;


use App\Models\Item;
use App\Models\Unidade;
use App\Models\Fornecedor;
use Illuminate\Http\Request;
use App\Models\ProdutoDetalhe;
class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $produtos = Item::with(['itemDetalhe', 'fornecedor'])->paginate(10);

        return view('app.produto.index', ['produtos' => $produtos, 'request' => $request->all()]);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $fornecedores = Fornecedor::all();

        $unidades = Unidade::all();
        return view('app.produto.create', ['unidades' => $unidades, 'fornecedores' => $fornecedores]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $regras = [
            'nome' => 'required|min:3|max:40',
            'descricao' => 'required|min:3|max:2000',
            'peso' =>'required|integer',
            'unidade_id' => 'required|exists:unidades,id',
            'fornecedor_id' => 'required|exists:fornecedores,id'

        ];

        $feedback = [
            'required' => 'O campo :attribute deve ser preenchido',
            'nome.min' => 'O campo nome deve ter, no mínimo, 3 caracteres.',
            'nome.max' => 'O campo nome deve ter, no máximo, 40 caracteres',
            'descricao.min' => 'O campo Descrição deve ter, no mínimo, 3 caracteres.',
            'descricao.max' => 'O campo Descrição deve ter, no máximo, 2000 caracteres',
            'peso.integer' => 'O campo peso deve ser um número inteiro',
            'unidade_id.exists' => 'A unidade de medida informada não existe',
            'fornecedor_id.exists' => 'O fornecedor informado não existe'

        ];

        $request->validate($regras, $feedback);

        Item::create($request->all());
        return redirect()->route('produto.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $produto)
    {
        return view('app.produto.show', ['produto' => $produto]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $produto)
    {
        $fornecedores = Fornecedor::all();
        $unidades = Unidade::all();
        // return view('app.produto.edit', ['produto' => $produto, 'unidades' => $unidades]);
        return view('app.produto.create', ['produto' => $produto, 'unidades' => $unidades, 'fornecedores' => $fornecedores]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $produto)
    {
        // dd($request->all());

        $regras = [
            'nome' => 'required|min:3|max:40',
            'descricao' => 'required|min:3|max:2000',
            'peso' =>'required|integer',
            'unidade_id' => 'required|exists:unidades,id',
            'fornecedor_id' => 'required|exists:fornecedores,id'
        ];

        $feedback = [
            'required' => 'O campo :attribute deve ser preenchido',
            'nome.min' => 'O campo nome deve ter, no mínimo, 3 caracteres.',
            'nome.max' => 'O campo nome deve ter, no máximo, 40 caracteres',
            'descricao.min' => 'O campo Descrição deve ter, no mínimo, 3 caracteres.',
            'descricao.max' => 'O campo Descrição deve ter, no máximo, 2000 caracteres',
            'peso.integer' => 'O campo peso deve ser um número inteiro',
            'unidade_id.exists' => 'A unidade de medida informada não existe',
            'fornecedor_id.exists' => 'O fornecedor informado não existe'
        ];

        $request->validate($regras, $feedback);

        $produto->update($request->all());
        return redirect()->route('produto.show', ['produto' => $produto->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $produto)
    {
       $produto->delete();
       return redirect()->route('produto.index');
    }
}
