<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
   protected $fillable = [
        'name', 'address', 'email', 'phone_number', 'status'
    ];

    public function orders()
    {
        return $this->hasMany(Orders::class);
    }
}