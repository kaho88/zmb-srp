<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateZmbSrpRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('zmb_srp_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->bigInteger('kill_id')->unique();
            $table->string('kill_hash')->nullable();
            $table->bigInteger('character_id')->nullable();
            $table->string('character_name')->nullable();
            $table->integer('ship_type_id')->nullable();
            $table->string('ship_type_name')->nullable();
            $table->decimal('zkb_value', 20, 2)->default(0);
            $table->integer('zkb_points')->default(0);
            $table->integer('status')->default(0);
            $table->string('approver')->nullable();
            $table->string('submitted_url');
            $table->mediumText('zkb_payload')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('zmb_srp_requests');
    }
}
