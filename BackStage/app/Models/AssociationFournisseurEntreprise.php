<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AssociationFournisseurEntreprise extends Model
{
    use HasFactory;
    public $timestamps=false;
    protected $table = 'association_fournisseur_entreprise';
    protected $primaryKey = ['fournisseur_id', 'entreprise_id'];
    public $incrementing = false;
    protected $fillable = ['fournisseur_id','entreprise_id'];
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    } 

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class, 'entreprise_id');
    }
}

