<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVendorInvoiceJobRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_invoice_job_records', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('record_id')->unsigned()->nullable();
            $table->integer('job_id')->unsigned()->nullable();
            $table->integer('vendor_invoice_id')->unsigned()->nullable();
            $table->date('completed_at')->nullable();
            $table->mediumText('notes')->nullable();
            
            $table->double('subtotal', 15, 2)->default(0.00);
            $table->double('tax', 15, 2)->default(0.00);
            $table->double('total', 15, 2)->default(0.00);

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('vendor_invoice_job_records', function(Blueprint $table) {
            $table->foreign('record_id')->references('id')->on('records');
            $table->foreign('job_id')->references('id')->on('jobs');
            $table->foreign('vendor_invoice_id')->references('id')->on('vendor_invoices');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_invoice_job_records');
    }
}
