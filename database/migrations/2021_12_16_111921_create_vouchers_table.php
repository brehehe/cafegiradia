<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVouchersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('login')->nullable();
            $table->string('password')->nullable();
            $table->string('plan')->nullable();
            $table->string('validity')->nullable();
            $table->string('expired')->nullable();
            $table->string('bandwidth')->nullable();
            $table->string('free')->nullable();
            $table->string('sellerfee')->nullable();
            $table->string('type')->nullable();
            $table->string('tipe')->nullable();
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
        Schema::dropIfExists('vouchers');
    }
}
