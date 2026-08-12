<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fornecedor;
use Illuminate\Support\Facades\DB;

class FornecedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //INSTANCIANDO O OBJETO
        $fornecedor = new Fornecedor();
        $fornecedor->nome = 'FORNECEDOR100';
        $fornecedor->site = 'fornecedor100.com.br';
        $fornecedor->uf = 'DF';
        $fornecedor->email = 'fornecedor100@mail.com';
        $fornecedor->save();


        // O MÉTODO CREATE (atenção para o atributo fillable da classe)
        Fornecedor::create([
            'nome' => 'FORNECEDOR 200',
            'site' => 'fornecedor200.com.br',
            'uf' => 'SP',
            'email' => 'fornecedor200.com.br'
        ]);

        // INSERT
        DB::table('fornecedores')->insert([
            'nome' => 'FORNECEDOR 300',
            'site' => 'fornecedor300.com.br',
            'uf' => 'PE',
            'email' => 'fornecedor300.com.br'
        ]);
    }
}
