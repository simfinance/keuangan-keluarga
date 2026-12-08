<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomePlanItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outcome_plan_items', function (Blueprint $table) {
            $table->id();
            $table->integer('id_header');
            $table->integer('category_id');
            $table->integer('family_id');
            $table->integer('amount');
            $table->integer('wallet_id');
            $table->integer('alert_percentage');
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
        Schema::dropIfExists('outcome_plan_items');
    }
}
