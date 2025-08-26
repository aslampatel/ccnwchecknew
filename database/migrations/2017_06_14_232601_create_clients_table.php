<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->string('name');
            $table->string('slug');
            $table->string('abn');
            $table->integer('address_id')->unsigned();
            $table->integer('invoice_terms')->nullable();
            $table->string('acc_email')->nullable();
            $table->boolean('auto_invoice')->default(true);
            $table->boolean('pos')->default(false);
            $table->boolean('is_active')->default(TRUE);
            $table->string('aworka_slug')->nullable();
            $table->string('xero_contact_id')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('address_id')->references('id')->on('addresses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('clients', function(Blueprint $table) {
        //     $table->dropForeign('clients_company_id_foreign');
        //     $table->dropForeign('clients_address_id_foreign');
        // });
        Schema::dropIfExists('clients');
    }
}
