<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $primaryKey = 'id_categorie';

    public $timestamps = false;

    protected $fillable = [
        'nom_categorie',
        'type_categorie',
        'id_utilisateur',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_categorie');
    }
}
