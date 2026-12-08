<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryIdToTransactionsTable extends Migration
{
    public function up()
    {
        if (
            Schema::hasTable('transactions') &&
            !Schema::hasColumn('transactions', 'category_id')
        )
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->integer('category_id')
                    ->nullable()
                    ->after('wallet_id');
            });
        }
    }

    public function down()
    {
        if (
            Schema::hasTable('transactions') &&
            Schema::hasColumn('transactions', 'category_id')
        )
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });
        }
    }
}