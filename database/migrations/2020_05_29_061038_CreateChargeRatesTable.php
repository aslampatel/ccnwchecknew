<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChargeRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('charge_rates')) {
            Schema::create('charge_rates', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('vendor_id');
                $table->float('rate');
                $table->integer('count');
                $table->date('start_date');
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
        //
        Schema::dropIfExists('charge_rates');
    }
}
