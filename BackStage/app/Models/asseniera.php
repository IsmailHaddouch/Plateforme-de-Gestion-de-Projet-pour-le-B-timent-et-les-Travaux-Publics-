<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asseniera extends Model
{
    use HasFactory;

    protected $table = 'asseniera';
    protected $primaryKey = 'id';
    public $timestamps = false;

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
