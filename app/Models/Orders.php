<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = ['member_id', 'user_id', 'invoice', 'total'];

    public function member() {
        return $this->belongsTo(Member::class);
    }

    // Relasi ke detail order
    // Orders.php
public function details() {
    return $this->hasMany(OrderDetails::class, 'order_id'); // pakai order_id sesuai tabel
}

}
