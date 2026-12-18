<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->string('tanggal');
            $table->string('tanggal1');
            $table->string('waktu');
            $table->string('jam');
            $table->string('kategori');
            $table->string('nominal');
            $table->string('hpp');
            $table->string('catatan');
            $table->string('nama_pembeli')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('table_id')->nullable();
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->unsignedBigInteger('voucher_id')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('bayar')->nullable();
            $table->string('kembalian')->nullable();
            $table->string('label')->nullable();
            $table->string('hari')->nullable();
            $table->string('bulan')->nullable();
            $table->string('tahun')->nullable();
            $table->string('keuntungan')->nullable();
            $table->string('penghasilan')->nullable();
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
        Schema::dropIfExists('billings');
    }
}
