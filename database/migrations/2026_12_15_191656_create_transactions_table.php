
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('id_transaction');
            $table->decimal('montant', 12, 2);
            $table->date('date_transaction');
            $table->enum('type_transaction', ['depense', 'revenu']);
            $table->enum('domaine', ['personnel', 'professionnel']);
            $table->string('description', 255)->nullable();
            $table->unsignedBigInteger('id_utilisateur');
            $table->unsignedBigInteger('id_categorie');

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateurs')
                  ->restrictOnDelete();

            $table->foreign([
                'id_categorie',
                'id_utilisateur',
                'type_transaction'
            ], 'fk_transaction_categorie')
            ->references([
                'id_categorie',
                'id_utilisateur',
                'type_categorie'
            ])
            ->on('categories')
            ->restrictOnDelete()
            ->restrictOnUpdate();
        });

        DB::statement('ALTER TABLE transactions ADD CONSTRAINT chk_montant_positif CHECK (montant > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
