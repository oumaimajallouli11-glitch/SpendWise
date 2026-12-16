<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $table = 'budgets';

    protected $primaryKey = 'id_budget';

    public $timestamps = false;

    protected $fillable = [
        'montant_budget',
        'mois',
        'annee',
        'id_utilisateur',
    ];

    protected function casts(): array
    {
        return [
            'montant_budget' => 'decimal:2',
            'mois' => 'integer',
            'annee' => 'integer',
        ];
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }
}
