<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletOwnersAndTransactionAllocationsTables extends Migration
{
    public function up()
    {
        Schema::create('wallet_owners', function (Blueprint $table) {
            $table->id();
            $table->integer('wallet_id');
            $table->integer('user_id');
            $table->integer('saldo_awal')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique([
                'wallet_id',
                'user_id'
            ]);
        });

        Schema::create('transaction_allocations', function (Blueprint $table) {
            $table->id();
            $table->integer('transaction_id');
            $table->integer('user_id');
            $table->string('direction');
            $table->integer('amount');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaction_allocations');
        Schema::dropIfExists('wallet_owners');
    }
}