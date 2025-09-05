<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_fournisseur';

public $timestamps =false;
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
    ];
}

