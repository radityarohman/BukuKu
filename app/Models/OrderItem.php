<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class OrderItem extends Model
{
  use HasFactory;

  protected $fillable = [
    'order_id',
    'buku_id',
    'judul_buku',
    'quantity',
    'unit_price',
    'total_price',
  ];

  public function order()
  {
    return $this->belongsTo(Order::class);
  }
}
