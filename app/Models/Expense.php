<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model { protected $fillable=['expense_date','description','amount']; protected $casts=['expense_date'=>'date']; }
