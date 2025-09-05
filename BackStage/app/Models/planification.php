<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Planification extends Model
{
    use HasFactory;

    protected $table = 'planification';

    protected $primaryKey = 'id_planification';

    protected $fillable = [
        'delais',
        'budget_planification',
    ];

    public $timestamps = false;
}

