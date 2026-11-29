<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockIn extends Model { protected $fillable=['reference_no','transaction_date','notes','total_cost']; protected $casts=['transaction_date'=>'date']; public function items(){return $this->hasMany(StockInItem::class);} }
