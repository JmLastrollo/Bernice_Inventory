<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockOut extends Model { protected $fillable=['reference_no','transaction_date','notes','total_sales','total_cost','gross_profit']; protected $casts=['transaction_date'=>'date']; public function items(){return $this->hasMany(StockOutItem::class);} }
