<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    protected $primaryKey = 'id_utilisateur';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'date_inscription',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    protected function casts(): array
    {
        return [
            'date_inscription' => 'datetime',
            'mot_de_passe' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe';
    }

    public function categories()
    {
        return $this->hasMany(Categorie::class, 'id_utilisateur');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_utilisateur');
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class, 'id_utilisateur');
    }
}
