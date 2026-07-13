<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class banks extends Model
{
    //
    protected $fillable = [
        "bank_name",
        "bank_code",
        "ifsc_code",
        "head_office",
        "email",
        "phone",
        "status"
    ];

    public function branches()
    {
        return $this->hasMany(branches::class);
    }

    public function users()
    {
        return $this->hasMany(users::class);
    }
}
