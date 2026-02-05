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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('idNotification');
            
            // Destinataire de la notification (un seul des deux sera rempli)
            $table->unsignedBigInteger('idUtilisateur')->nullable();
            $table->unsignedBigInteger('idPsychologue')->nullable();
            
            // Message concerné
            $table->unsignedBigInteger('idMessage')->nullable();
            
            // Informations de la notification
            $table->string('type'); // 'nouveau_message', 'discussion_prise', 'discussion_close'
            $table->text('contenu'); // Le texte de la notification
            $table->boolean('lu')->default(false);
            
            // Clés étrangères
            $table->foreign('idUtilisateur')
                  ->references('idUtilisateur')
                  ->on('utilisateurs')
                  ->onDelete('cascade');
                  
            $table->foreign('idPsychologue')
                  ->references('idPsychologue')
                  ->on('psychologues')
                  ->onDelete('cascade');
                  
            $table->foreign('idMessage')
                  ->references('idMessage')
                  ->on('messages')
                  ->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
