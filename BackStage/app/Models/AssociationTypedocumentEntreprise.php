<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationTypedocumentEntreprise extends Model
{
    use HasFactory;

    protected $table = 'typedocument_entreprise';

    protected $fillable = [
        'id_typedocument',
        'id_entreprise',
    ];

    public $timestamps = false;
}

