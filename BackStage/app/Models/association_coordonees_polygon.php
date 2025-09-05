<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssociationCoordoneesPolygon extends Model
{
    protected $table = 'association_coordonees_polygon';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_coordonees',
        'id_polygon',
    ];

    public function coordonees()
    {
        return $this->belongsTo(Coordonees::class, 'id_coordonees');
    }

    public function polygon()
    {
        return $this->belongsTo(Polygon::class, 'id_polygon');
    }
}

