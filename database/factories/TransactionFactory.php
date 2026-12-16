<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'montant' => fake()->randomFloat(2, 10, 5000),

            'date_transaction' => fake()->dateTimeBetween(
                '-3 months',
                'now'
            )->format('Y-m-d'),

            'domaine' => fake()->randomElement([
                'personnel',
                'professionnel'
            ]),

            'description' => fake()->sentence(5),

            'id_categorie' => Categorie::factory(),

            'id_utilisateur' => function (array $attributes) {
                return Categorie::findOrFail(
                    $attributes['id_categorie']
                )->id_utilisateur;
            },

            'type_transaction' => function (array $attributes) {
                return Categorie::findOrFail(
                    $attributes['id_categorie']
                )->type_categorie;
            },
        ];
    }
}
