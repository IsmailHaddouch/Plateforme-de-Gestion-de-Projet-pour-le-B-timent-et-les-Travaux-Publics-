<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Polygon extends Model
{
    protected $table = 'polygon';
    protected $primaryKey = 'id_polygon';
    public $timestamps = false;

    protected $fillable = [
        'color',
        'nom',
    ];

    // Vous pouvez ajouter des relations ou des méthodes ici
}

