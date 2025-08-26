<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('client_id')->unsigned()->nullable();
            $table->string('invoice_slug')->nullable();
            $table->string('currency')->nullable();
            $table->string('reference')->nullable();
            $table->string('xero_id')->nullable();
            $table->string('status')->default('unpaid');
            $table->date('created_date')->nullable();
            $table->date('due_date')->nullable();
            $table->boolean('custom')->default(false);
            $table->json('payload')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('clients');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
