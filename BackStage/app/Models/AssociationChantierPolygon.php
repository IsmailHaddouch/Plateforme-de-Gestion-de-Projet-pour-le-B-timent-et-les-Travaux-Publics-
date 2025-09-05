<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationChantierPolygon extends Model
{
    protected $table = 'association_chantier_polygon';
    public $timestamps = false;

    protected $fillable = [
        'chantier_id',
        'polygon_id',
    ];

    public function chantier()
    {
        return $this->belongsTo(Chantier::class, 'chantier_id');
    }

    public function polygon()
    {
        return $this->belongsTo(Polygon::class, 'polygon_id');
    }
}
