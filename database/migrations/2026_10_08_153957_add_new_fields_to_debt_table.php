<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToDebtTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('debt', 'family_id'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->integer('family_id')
                    ->nullable()
                    ->after('id');
            });
        }

        if (!Schema::hasColumn('debt', 'transaction_id'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->integer('transaction_id')
                    ->nullable()
                    ->after('family_id');
            });
        }

        if (!Schema::hasColumn('debt', 'arah'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->string('arah')
                    ->nullable()
                    ->after('transaction_id');
            });
        }

        if (!Schema::hasColumn('debt', 'pihak_nama'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->string('pihak_nama')
                    ->nullable()
                    ->after('arah');
            });
        }

        if (!Schema::hasColumn('debt', 'pihak_user_id'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->integer('pihak_user_id')
                    ->nullable()
                    ->after('pihak_nama');
            });
        }

        if (!Schema::hasColumn('debt', 'is_saldo_awal'))
        {
            Schema::table('debt', function (Blueprint $table)
            {
                $table->boolean('is_saldo_awal')
                    ->default(false)
                    ->after('pihak_user_id');
            });
        }

        DB::statement("
            ALTER TABLE debt
            MODIFY debitur INT NULL,
            MODIFY kreditur INT NULL
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        /*
         * Tidak menghapus kolom karena sebagian kolom mungkin
         * sudah ada sebelum migration ini dibuat.
         */
    }
}