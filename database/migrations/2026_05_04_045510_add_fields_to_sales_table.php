<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up()
{
    Schema::table('sales', function (Blueprint $table) {
        $table->unsignedBigInteger('product_id')->after('id');
        $table->integer('quantity')->after('product_id');
        $table->decimal('total', 10, 2)->after('quantity');
    });
}

public function down()
{
    Schema::table('sales', function (Blueprint $table) {
        $table->dropColumn(['product_id', 'quantity', 'total']);
    });
}

};
