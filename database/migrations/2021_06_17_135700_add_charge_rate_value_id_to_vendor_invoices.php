<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddChargeRateValueIdToVendorInvoices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('vendor_invoices', function (Blueprint $table) {
            $table->unsignedInteger('charge_rate_value_id')->nullable();
            $table->foreign('charge_rate_value_id')->references('id')->on('charge_rate_values');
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
