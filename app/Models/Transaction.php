<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $primaryKey = 'id_transaction';

    public $timestamps = false;

    protected $fillable = [
        'montant',
        'date_transaction',
        'type_transaction',
        'domaine',
        'description',
        'id_utilisateur',
        'id_categorie',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_transaction' => 'date',
        ];
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }
}
