
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id('id_categorie');
            $table->string('nom_categorie', 50);
            $table->enum('type_categorie', ['depense', 'revenu']);
            $table->unsignedBigInteger('id_utilisateur');

            $table->foreign('id_utilisateur')
                  ->references('id_utilisateur')
                  ->on('utilisateurs')
                  ->restrictOnDelete();

            $table->unique([
                'id_categorie',
                'id_utilisateur',
                'type_categorie'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
