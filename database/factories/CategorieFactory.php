<?php

namespace Database\Factories;

use App\Models\Categorie;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['depense', 'revenu']);

        $categories = $type === 'depense'
            ? ['Transport', 'Alimentation', 'Logement', 'Shopping', 'Materiel', 'Sante']
            : ['Salaire', 'Freelance', 'Prime', 'Vente'];

        return [
            'nom_categorie' => fake()->randomElement($categories),
            'type_categorie' => $type,
            'id_utilisateur' => User::factory(),
        ];
    }
}
