<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssociationPrivilegesRole extends Model
{
    use HasFactory;
public  $timestamps=false;
    protected $table = 'association_privileges_role'; 
    protected $fillable = [
        'id_privilege',
        'id_role',
    ];

    
    public function privilege()
    {
        return $this->belongsTo(Privilege::class, 'id_privilege');
    }

    
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }
}

