<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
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
        return $this->belongsTo(Bank::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}