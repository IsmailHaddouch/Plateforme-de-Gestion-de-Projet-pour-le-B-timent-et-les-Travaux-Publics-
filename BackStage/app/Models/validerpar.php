<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValiderPar extends Model
{
    use HasFactory;

    protected $table = 'validerpar';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_utilisateur',
        'id_tache',
    ];

    // Relations
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }

    public function tache()
    {
        return $this->belongsTo(Tache::class, 'id_tache');
    }
}
