<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeRisque extends Model
{
    use HasFactory;
    protected $table = 'type_risque';
    protected $primaryKey = 'id_type_risque';

    protected $fillable = [
        'nom_type_risque',
    ];

    public $timestamps = false;
}

