<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
     Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['product_code', 'quantity']);
        // total_price TETAP dipertahankan
    });
}


public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->string('product_code')->nullable();
        $table->integer('quantity')->nullable();
    });
}
};
