<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Suivi commercial des demandes de démo : note interne de l'équipe
 * (appels passés, date de démo convenue…), jamais visible du prospect.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demande_demo', function (Blueprint $table) {
            $table->text('note_interne')->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('demande_demo', function (Blueprint $table) {
            $table->dropColumn('note_interne');
        });
    }
};
