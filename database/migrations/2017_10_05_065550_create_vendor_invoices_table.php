<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVendorInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vendor_id')->unsigned()->nullable();
            $table->string('invoice_slug')->nullable();
            $table->string('currency')->nullable();
            $table->string('reference')->nullable();
            $table->string('status')->default('unpaid');
            $table->date('created_date')->nullable();
            $table->date('due_date')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('vendor_invoices', function(Blueprint $table) {
            $table->foreign('vendor_id')->references('id')->on('vendors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_invoices');
    }
}
