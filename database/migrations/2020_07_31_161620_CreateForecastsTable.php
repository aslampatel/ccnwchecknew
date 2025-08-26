<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateForecastsTable extends Migration
{
    /**
     * Run the migrations.
     * 
     * 
     * for forecasts the current month
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('forecasts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('vendor_id');
            $table->float('forecasted_total'); // the forecast at n day until the end of the month
            $table->float('actual_total'); //  the total of jobs completed
            $table->date('date');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
