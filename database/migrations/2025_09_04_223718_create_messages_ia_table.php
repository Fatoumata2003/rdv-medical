<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages_ia', function (Blueprint $table) {
            $table->id();

            // ✅ Correction ici
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('utilisateurs')->onDelete('cascade');

            $table->text('question');
            $table->text('reponse');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages_ia');
    }
};
