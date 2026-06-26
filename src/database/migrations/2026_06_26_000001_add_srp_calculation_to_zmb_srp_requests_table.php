<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSrpCalculationToZmbSrpRequestsTable extends Migration
{
    public function up()
    {
        Schema::table('zmb_srp_requests', function (Blueprint $table) {
            $table->string('srp_value_mode')->default('ship_fit')->after('zkb_points');
            $table->decimal('srp_percent', 5, 2)->default(90)->after('srp_value_mode');
            $table->decimal('srp_base_value', 20, 2)->default(0)->after('srp_percent');
            $table->decimal('srp_amount', 20, 2)->default(0)->after('srp_base_value');
        });
    }

    public function down()
    {
        Schema::table('zmb_srp_requests', function (Blueprint $table) {
            $table->dropColumn([
                'srp_value_mode',
                'srp_percent',
                'srp_base_value',
                'srp_amount',
            ]);
        });
    }
}
