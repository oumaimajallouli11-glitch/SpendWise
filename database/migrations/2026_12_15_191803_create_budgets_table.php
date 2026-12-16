<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {

            $table->id('id_budget');
            $table->decimal('montant_budget', 12, 2);
            $table->integer('mois');
            $table->integer('annee');
            $table->unsignedBigInteger('id_utilisateur');

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateurs')
                  ->restrictOnDelete();

            $table->unique([
                'id_utilisateur',
                'mois',
                'annee'
            ]);
        });

        DB::statement('ALTER TABLE budgets ADD CONSTRAINT chk_budget_positif CHECK (montant_budget > 0)');

        DB::statement('ALTER TABLE budgets ADD CONSTRAINT chk_budget_mois CHECK (mois BETWEEN 1 AND 12)');

        DB::statement('ALTER TABLE budgets ADD CONSTRAINT chk_budget_annee CHECK (annee > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};