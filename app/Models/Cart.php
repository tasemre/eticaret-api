<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id'
    ];

    // ✅ Sepet öğeleri ilişkisi
    public function items()
    {
        return $this->hasMany(CartItem::class); // DOĞRU MODEL BURADA
    }

    // ✅ Sepet sahibi kullanıcı ilişkisi
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}