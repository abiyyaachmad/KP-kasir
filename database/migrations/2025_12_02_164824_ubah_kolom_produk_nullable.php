<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UbahKolomProdukNullable extends Migration
{
    public function up()
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->integer('harga_beli')->nullable()->change();
            $table->integer('stok')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->integer('harga_beli')->nullable(false)->change();
            $table->integer('stok')->nullable(false)->change();
        });
    }
}
