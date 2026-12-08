<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebtPaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('debt_payments', function (Blueprint $table)
        {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('debt_id');
            $table->unsignedBigInteger('transaction_id');
            $table->integer('amount');
            $table->date('date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('debt_id')
                ->references('id')
                ->on('debt')
                ->onDelete('cascade');

            $table->foreign('transaction_id')
                ->references('id')
                ->on('transactions')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('debt_payments');
    }
}