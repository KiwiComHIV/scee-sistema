<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id(); // ID gerado pelo SGBD [cite: 15]
            $table->string('nome'); // [cite: 14]
            $table->text('descricao')->nullable(); // [cite: 14]

            // Status: Obrigatório e automático como "Disponível" na inserção [cite: 15]
            $table->enum('status', ['Disponível', 'Emprestado'])->default('Disponível');

            // Campos para o Registro de Empréstimo [cite: 23, 24]
            $table->string('requerente')->nullable(); // Nome de quem pegou [cite: 23]
            $table->timestamp('data_emprestimo')->nullable(); // Data do momento da ação [cite: 24]

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
