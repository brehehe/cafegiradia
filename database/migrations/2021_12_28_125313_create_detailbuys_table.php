<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailbuysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detailbuys', function (Blueprint $table) {
            $table->id();
            $table->string('tanggal');
            $table->string('tanggal1');
            $table->string('kategori');
            $table->string('nominal');
            $table->string('hpp');
            $table->string('catatan');
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('bayar')->nullable();
            $table->string('kembalian')->nullable();
            $table->string('label')->nullable();
            $table->string('hari')->nullable();
            $table->string('bulan')->nullable();
            $table->string('tahun')->nullable();
            $table->string('keuntungan')->nullable();
            $table->string('pengeluran')->nullable();
            $table->uuid('user_id')->nullable();
            $table->string('akun_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('detailbuys');
    }
}
