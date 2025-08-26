<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMonthlyAggregatedForecastsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        DB::statement("
           CREATE OR REPLACE VIEW monthly_aggregated_forecasts AS  
            (
                SELECT
                    *,
	                DATE_FORMAT(date, '%Y-%m-01') AS filterable_month_date
                FROM forecasts WHERE deleted_at IS NULL
            )
        ");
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
