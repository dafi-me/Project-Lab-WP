<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'qty'
    ];

    public function customer_cart(){
        return $this->hasOne(Customer::class);
    }

    public function cart_detail(){
        return$this->hasMany(CartDetail::class);
    }
}
