<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReviseDebtAndTransactionHutangStructure extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('transactions', 'is_hutang'))
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->boolean('is_hutang')->default(false)->after('notes');
            });
        }

        if (!Schema::hasColumn('transactions', 'debitur'))
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->integer('debitur')->nullable()->after('is_hutang');
            });
        }

        if (!Schema::hasColumn('debt', 'family_id'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->integer('family_id')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('debt', 'transaction_id'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->integer('transaction_id')->nullable()->after('family_id');
            });
        }

        if (!Schema::hasColumn('debt', 'arah'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->string('arah')->nullable()->after('transaction_id');
            });
        }

        if (!Schema::hasColumn('debt', 'pihak_nama'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->string('pihak_nama')->nullable()->after('arah');
            });
        }

        if (!Schema::hasColumn('debt', 'pihak_user_id'))
        {
            Schema::table('debt', function (Blueprint $table) {
                $table->integer('pihak_user_id')->nullable()->after('pihak_nama');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('transactions', 'debitur'))
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('debitur');
            });
        }

        if (Schema::hasColumn('transactions', 'is_hutang'))
        {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropColumn('is_hutang');
            });
        }

        $columns = [];

        foreach ([
            'family_id',
            'transaction_id',
            'arah',
            'pihak_nama',
            'pihak_user_id'
        ] as $column)
        {
            if (Schema::hasColumn('debt', $column))
            {
                $columns[] = $column;
            }
        }

        if (!empty($columns))
        {
            Schema::table('debt', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
}