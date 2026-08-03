<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMobileToTributesTable extends Migration
{
    public function up()
    {
        Schema::table('tributes', function (Blueprint $table) {
            $table->string('mobile',20)->after('name');
        });
    }

    public function down()
    {
        Schema::table('tributes', function (Blueprint $table) {
            $table->dropColumn('mobile');
        });
    }
}