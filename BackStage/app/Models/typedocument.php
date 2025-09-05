<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeDocument extends Model
{
    use HasFactory;

    protected $table = 'typedocument';

    protected $primaryKey = 'id_document';

    protected $fillable = [
        'typedocument',
    ];

    public $timestamps = false;
}
