<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('medecin_id');
            $table->dateTime('date_heure');
            $table->string('motif'); // ✅ ajout du champ manquant
            $table->enum('statut', ['en_attente', 'confirmé', 'refusé'])->default('en_attente');
            $table->enum('mode_paiement', ['en_ligne', 'cabinet'])->nullable();
            $table->enum('statut_paiement', ['en_attente', 'payé', 'remboursé'])->default('en_attente');
            $table->string('reference')->nullable();
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->foreign('medecin_id')->references('id')->on('utilisateurs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};
