<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    protected $fillable = [
        'employee_id',
        'name',
        'username',
        'email',
        'mobile',
        'role',
        'account_number',
        'bank_id',
        'branch_id',
        'pin',
        'balance',
        'status'
    ];

    public function bank()
    {
        return $this->belongsTo(banks::class);
    }

    public function branch()
    {
        return $this->belongsTo(branches::class);
    }

    public function transactions()
    {
        return $this->hasMany(transactions::class);
    }
}