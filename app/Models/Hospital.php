<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'hospital_name',
        'hospital_address',
        'email',
        'hospital_phone_number',
    ];

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }
}
