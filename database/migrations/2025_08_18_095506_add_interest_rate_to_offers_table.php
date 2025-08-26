<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('offers', function (Blueprint $table) {
        $table->decimal('interest_rate', 5, 2)->after('description')->nullable();
    });
}

public function down()
{
    Schema::table('offers', function (Blueprint $table) {
        $table->dropColumn('interest_rate');
    });
}

};
