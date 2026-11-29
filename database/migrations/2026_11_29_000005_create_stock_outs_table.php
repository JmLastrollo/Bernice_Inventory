<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('stock_outs',function(Blueprint $t){$t->id();$t->string('reference_no')->unique();$t->date('transaction_date');$t->text('notes')->nullable();$t->decimal('total_sales',14,2)->default(0);$t->decimal('total_cost',14,2)->default(0);$t->decimal('gross_profit',14,2)->default(0);$t->timestamps();}); } public function down():void{Schema::dropIfExists('stock_outs');} };
