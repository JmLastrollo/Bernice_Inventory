<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $fillable=['category_id','sku','name','unit','quantity','minimum_stock','is_active'];
 protected $casts=['quantity'=>'decimal:2','minimum_stock'=>'decimal:2','is_active'=>'boolean'];
 public function category(){return $this->belongsTo(Category::class);}
}
