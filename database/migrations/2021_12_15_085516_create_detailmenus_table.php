<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailmenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detailmenus', function (Blueprint $table) {
            $table->id();
            $table->string('tanggal');
            $table->string('jumlah')->nullable();
            $table->string('masuk')->nullable();
            $table->string('kurang')->nullable();
            $table->string('total')->nullable();
            $table->string('tipe')->nullable();
            $table->string('harga_beli')->nullable();
            $table->text('keterangan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('menu_id');
            $table->string('hari')->nullable();
            $table->string('bulan')->nullable();
            $table->string('tahun')->nullable();
            $table->string('tanggal1')->nullable();
            $table->string('pengeluran')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->unsignedBigInteger('detailbuy_id')->nullable();
            $table->string('tax_id')->nullable();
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
        Schema::dropIfExists('detailmenus');
    }
}
