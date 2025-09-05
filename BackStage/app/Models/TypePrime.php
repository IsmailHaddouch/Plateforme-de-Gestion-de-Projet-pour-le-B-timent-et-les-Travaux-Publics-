<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypePrime extends Model
{
    use HasFactory;
public $timestamps=false;
    protected $table = 'type_prime';
    protected $primaryKey = 'id_type_prime';
    protected $fillable = ['nom_type_prime'];
}
