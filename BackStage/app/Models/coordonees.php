<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coordonees extends Model
{
    use HasFactory;

    protected $table = 'coordonees';
    protected $primaryKey = 'id_coordonees';
    public $timestamps = false;

    protected $fillable = [
        'latlngs' ,
        'type'

    ];
}
