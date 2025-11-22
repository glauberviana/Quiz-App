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
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            // Chave estrangeira ligada ao usuário. Se o usuário for deletado, apaga os resultados.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('score'); // Quantidade de acertos
            $table->integer('total_questions')->default(10); // Total de perguntas do quiz
            $table->integer('time_taken'); // Tempo total em segundos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};