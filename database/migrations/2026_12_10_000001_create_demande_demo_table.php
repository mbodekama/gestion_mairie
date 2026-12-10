<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Demandes de démonstration reçues depuis la page commerciale publique.
 *
 * Seule table alimentée par un formulaire public (cf. CLAUDE.md). Aucune
 * donnée fiscale : uniquement les coordonnées du prospect et son message.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_demo', function (Blueprint $table) {
            $table->id();
            // N° d'ordre métier (ex : DEM-2026-000001), attribué après insertion
            $table->string('numero', 20)->nullable()->unique();
            $table->string('nom', 120);
            $table->string('collectivite', 150);
            $table->string('fonction', 120)->nullable();
            $table->string('telephone', 30);
            $table->string('email', 150);
            $table->text('message')->nullable();
            // Consentement explicite au traitement des coordonnées
            $table->boolean('consentement')->default(false);
            $table->timestampTz('consenti_le')->nullable();
            // NOUVELLE | EN_COURS | TRAITEE
            $table->string('statut', 16)->default('NOUVELLE');
            // Adresse IP d'origine, conservée pour la lutte contre les abus
            $table->string('adresse_ip', 45)->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestampsTz();

            $table->index(['statut', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_demo');
    }
};
