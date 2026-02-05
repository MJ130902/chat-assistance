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
        Schema::create('discussions', function (Blueprint $table) {
            $table->id('idDiscussion');
            $table->dateTime('dateDebut');
            $table->string('statut')->default('ouverte'); // 'ouverte' ou 'fermée'
            
            // Clés étrangères
            $table->unsignedBigInteger('idUtilisateur');
            $table->unsignedBigInteger('idPsychologue')->nullable();
            
            $table->foreign('idUtilisateur')
                  ->references('idUtilisateur')
                  ->on('utilisateurs')
                  ->onDelete('cascade');
                  
            $table->foreign('idPsychologue')
                  ->references('idPsychologue')
                  ->on('psychologues')
                  ->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discussions');
    }
};
