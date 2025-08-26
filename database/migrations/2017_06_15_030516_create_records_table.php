<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('records', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->unsigned();
            $table->integer('vendor_id')->unsigned()->nullable();
            $table->integer('subcontractor_id')->unsigned()->nullable();
            $table->date('due_date');
            $table->string('price')->nullable();
            $table->string('status')->default('upcoming');
            $table->text('notes')->nullable();
            $table->text('issues')->nullable();
            $table->string('safety_status')->default('none');
            $table->string('complaint_status')->default('none');
            $table->mediumText('safety_comment')->nullable();
            $table->mediumText('img_urls')->nullable();
            $table->mediumText('signature_url')->nullable();
            $table->string('invoice_status')->nullable();
            $table->date('date_complete')->nullable();
            $table->date('upload_at')->nullable();

            // TODO::not sure if this works
            $table->string('aworka_slug')->unique()->nullable();
            
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('records', function(Blueprint $table) {
            $table->foreign('vendor_id')->references('id')->on('vendors');
            $table->foreign('subcontractor_id')->references('id')->on('subcontractors');
            $table->foreign('job_id')->references('id')->on('jobs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('records', function(Blueprint $table) {
            $table->dropForeign('records_vendor_id_foreign');
            $table->dropForeign('records_subcontractor_id_foreign');
            $table->dropForeign('records_job_id_foreign');
        });
        Schema::dropIfExists('records');
    }
}
