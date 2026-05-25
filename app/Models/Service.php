<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public function soldiers()
{
    return $this->belongsToMany(Soldier::class, 'soldier_services');
}
}
