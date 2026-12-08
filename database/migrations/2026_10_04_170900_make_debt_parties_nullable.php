<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeDebtPartiesNullable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('debt'))
        {
            DB::statement('ALTER TABLE debt MODIFY debitur INT NULL');
            DB::statement('ALTER TABLE debt MODIFY kreditur INT NULL');
        }
    }

    public function down()
    {
        if (Schema::hasTable('debt'))
        {
            DB::statement('ALTER TABLE debt MODIFY debitur INT NOT NULL');
            DB::statement('ALTER TABLE debt MODIFY kreditur INT NOT NULL');
        }
    }
}