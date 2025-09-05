<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationServiceEmploye extends Model
{
    use HasFactory;

    protected $table = 'association_service_employe';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_service',
        'id_employe',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe');
    }
}

