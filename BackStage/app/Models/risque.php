<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risque extends Model
{
    use HasFactory;
    protected $table = 'risque';
    protected $primaryKey = 'id_risque';

    protected $fillable = [
        'nom_risque',
    ];

    public $timestamps = false;
}

