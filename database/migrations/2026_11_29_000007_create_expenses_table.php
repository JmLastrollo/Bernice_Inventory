<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('expenses',function(Blueprint $t){$t->id();$t->date('expense_date');$t->string('description');$t->decimal('amount',14,2);$t->timestamps();$t->index('expense_date');}); } public function down():void{Schema::dropIfExists('expenses');} };
