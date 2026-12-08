<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSaldoAwalToDebtTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('debt', 'is_saldo_awal'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->boolean('is_saldo_awal')
                    ->default(false)
                    ->after('pihak_user_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('debt', 'is_saldo_awal'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->dropColumn('is_saldo_awal');
            });
        }
    }
}