<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //CRIANDO A COLUNA EM PRODUTOS QUE VAI RECEBER A FK DE FORNECEDORES
        Schema::table('produtos', function(Blueprint $table){
            //INSERE UM REGISTRO DE FORNECEDOR PARA ESTABELECER UM RELACIONAMENTO
            $fornecedor_id = DB::table('fornecedores')->insertGetId([
                'nome' => 'Fornecedor pafdrão SG',
                'site' => 'fornecedorpadraosg.com.br',
                'uf'   => 'SP',
                'email'=> 'contato@fornecedorpadraosg.com.br'
            ]);
            $table->unsignedBigInteger('fornecedor_id')->default($fornecedor_id)->after('id');
            $table->foreign('fornecedor_id')->references('id')->on('fornecedores');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produtos', function(Blueprint $table){

            $table->dropforeign('produtos_fornecedor_id_foreign');
            $table->dropColumn('fornecedor_id');
    });
    }
};
