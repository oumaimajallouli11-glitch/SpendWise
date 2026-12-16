
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {

            $table->id('id_utilisateur');
            $table->string('nom', 50);
            $table->string('prenom', 50);
            $table->string('email', 150)->unique();
            $table->string('mot_de_passe', 255);
            $table->dateTime('date_inscription')->useCurrent();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
