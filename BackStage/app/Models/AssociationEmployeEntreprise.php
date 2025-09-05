<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationEmployeEntreprise extends Model
{
    protected $table = 'association_employe_entreprise';
    protected $primaryKey = (['id_employe', 'id_entreprise']);
    public $timestamps = true;
    public $incrementing = false;
    protected $fillable = [
        'id_employe',
        'id_entreprise',
    ];

    public function employe()
    {
        return $this->belongsTo('App\Models\Employe', 'id_emloye');
    }

    public function entreprise()
    {
        return $this->belongsTo('App\Models\Entreprise', 'id_entreprise');
    }
}

