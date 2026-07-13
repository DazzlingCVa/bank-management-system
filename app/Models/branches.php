<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class branches extends Model
{
    protected $fillable = [
        'bank_id',
        'branch_name',
        'branch_code',
        'ifsc_code',
        'manager_name',
        'phone',
        'email',
        'city',
        'address',
        'status'
    ];

    public function bank()
    {
        return $this->belongsTo(banks::class);
    }

    public function users()
    {
        return $this->hasMany(users::class);
    }
}