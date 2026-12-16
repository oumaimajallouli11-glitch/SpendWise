<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Transaction;
use App\Models\Budget;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@spendwise.ma'],
            [
                'nom' => 'Demo',
                'prenom' => 'Utilisateur',
                'mot_de_passe' => 'SpendWise123',
                'date_inscription' => now(),
            ]
        );

        $categories = [
            ['Salaire', 'revenu'],
            ['Freelance', 'revenu'],
            ['Alimentation', 'depense'],
            ['Transport', 'depense'],
            ['Logement', 'depense'],
            ['Shopping', 'depense'],
            ['Materiel', 'depense'],
            ['Sante', 'depense'],
        ];

        foreach ($categories as [$nom, $type]) {
            $categorie = Categorie::firstOrCreate([
                'nom_categorie' => $nom,
                'type_categorie' => $type,
                'id_utilisateur' => $user->id_utilisateur,
            ]);

            if (!$categorie->transactions()->exists()) {
                Transaction::factory()->count(3)->create([
                    'id_utilisateur' => $user->id_utilisateur,
                    'id_categorie' => $categorie->id_categorie,
                    'type_transaction' => $type,
                ]);
            }
        }

        Budget::firstOrCreate(
            [
                'id_utilisateur' => $user->id_utilisateur,
                'mois' => now()->month,
                'annee' => now()->year,
            ],
            [
                'montant_budget' => 5000,
            ]
        );
    }
}
