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
        Schema::create('messages', function (Blueprint $table) {
            $table->id('idMessage');
            $table->text('contenu');
            $table->string('emetteur'); // 'utilisateur' ou 'psychologue'
            
            // Clé étrangère vers la discussion
            $table->unsignedBigInteger('idDiscussion');
            $table->foreign('idDiscussion')
                  ->references('idDiscussion')
                  ->on('discussions')
                  ->onDelete('cascade');
            
            $table->timestamps(); // utilise created_at comme dateEnvoi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
