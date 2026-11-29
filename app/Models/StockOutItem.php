<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockOutItem extends Model { protected $fillable=['stock_out_id','product_id','quantity','unit_cost','subtotal_sales','subtotal_cost','gross_profit']; public function stockOut(){return $this->belongsTo(StockOut::class);} public function product(){return $this->belongsTo(Product::class);} }
