<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationRisqueTypeRisque extends Model
{
    use HasFactory;

    protected $table = 'association_risque_type_risque';
    protected $primaryKey = ['id_risque', 'id_type_risque'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_risque',
        'id_type_risque',
    ];

    public function risque()
    {
        return $this->belongsTo(Risque::class, 'id_risque', 'id_risque');
    }

    public function typeRisque()
    {
        return $this->belongsTo(TypeRisque::class, 'id_type_risque', 'id_type_risque');
    }
}

