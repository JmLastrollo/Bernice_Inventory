<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('stock_in_items',function(Blueprint $t){$t->id();$t->foreignId('stock_in_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->decimal('quantity',12,2);$t->decimal('unit_cost',12,2);$t->decimal('subtotal',14,2);$t->timestamps();}); } public function down():void{Schema::dropIfExists('stock_in_items');} };
