<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cloth extends Model
{
    use HasFactory;

    protected $table = 'cloths';

    protected $fillable = [
        'name',
        'price',
        'size',
        'qty',
        'img_url'
     ];

    //  public function cart()
    //  {
    //     return $this->belongsTo(Cart::class);
    //  }

    public function transaction_product(){
        return $this->belongsTo(TransactionDetail::class);
    }

    public function cart_detail(){
        return $this->hasOne(CartDetail::class);
    }

}

