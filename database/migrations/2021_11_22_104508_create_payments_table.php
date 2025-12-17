<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->string('respond_code', 10);
            $table->integer('pt_invoice');
            $table->decimal('amount', 7, 2);
            $table->string('currency', 10);
            $table->integer('reference_no');
            $table->integer('transaction_id');
            $table->string('card_brand', 10);
            $table->string('card_first_six_digits', 10);
            $table->string('card_last_four_digits', 10);
            $table->integer('discount')->nullable();

            $table->uuid('promo_id')->nullable();
            $table->foreign('promo_id')->references('id')->on('promocodes')->onDelete('set null');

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
        Schema::dropIfExists('payments');
    }
}
