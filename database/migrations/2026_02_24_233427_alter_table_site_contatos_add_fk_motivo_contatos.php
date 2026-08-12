<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        //  ADICIONANDO A COLUNA MOTIVO_CONTATOS_ID
        Schema::table('site_contatos', function (Blueprint $table) {
            $table->unsignedBigInteger('motivo_contatos_id');
        });

        // ATRIBUINDO MOTIVO_CONTATO PARA A NOVA COLUNA MOTIVO_CONTATOS_ID
        DB::statement('update site_contatos set motivo_contatos_id = motivo_contato');

        // CRIANDO DA FK REMOVER A COLUNA MOTIVO_CONTATO
        Schema::table('site_contatos', function (Blueprint $table) {
            $table->foreign('motivo_contatos_id')
            ->references('id')
            ->on('motivo_contatos');
            $table->dropColumn('motivo_contato');        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // CRIANDO A COLUNA MOTIVO_CONTATO e REMOVENDO A FK
        Schema::table('site_contatos', function (Blueprint $table) {
            $table->integer('motivo_contato');     
            $table->dropForeign('site_contatos_motivo_contatos_id_foreign');        });


        // ATRIBUINDO MOTIVO_CONTATO_ID PARA A NOVA COLUNA MOTIVO_CONTATOS
        DB::statement('update site_contatos set motivo_contato = motivo_contatos_id');


        //REMOVENDO A COLUNA MOTIVO_CONTATOWS_ID
        Schema::table('site_contatos', function (Blueprint $table) {
            $table->dropColumn('motivo_contatos_id');
        });

    }
};
