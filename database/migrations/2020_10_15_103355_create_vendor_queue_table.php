<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVendorQueueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('vendor_queues')) {
            Schema::create('vendor_queues', function (Blueprint $table) {
                $table->increments('id');

                $table->unsignedInteger('current_vendor_id')->nullable();
                $table->foreign('current_vendor_id')->references('id')->on('vendors');

                $table->unsignedInteger('new_vendor_id')->nullable();
                $table->foreign('new_vendor_id')->references('id')->on('vendors');

                $table->date('apply_from');
                
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_queues');
    }
}
