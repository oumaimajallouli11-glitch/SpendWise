<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetFactory extends Factory
{
    protected $model = Budget::class;

    public function definition(): array
    {
        return [
            'montant_budget' => fake()->randomFloat(2, 1000, 10000),
            'mois' => fake()->numberBetween(1, 12),
            'annee' => now()->year,
            'id_utilisateur' => User::factory(),
        ];
    }
}
