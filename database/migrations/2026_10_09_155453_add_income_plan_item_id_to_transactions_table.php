
<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIncomePlanItemIdToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('income_plan_item_id')
                ->nullable()
                ->after('category_id');

            $table->index(
                'income_plan_item_id',
                'transactions_income_plan_item_id_index'
            );
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(
                'transactions_income_plan_item_id_index'
            );

            $table->dropColumn('income_plan_item_id');
        });
    }
}
