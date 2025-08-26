<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('organisation_id')->unsigned();
            $table->integer('address_id')->unsigned();
            $table->string('name');
            $table->string('country');
            $table->string('currency');
            $table->string('abn');

            $table->string('website')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();

            $table->string('bank_bsb')->nullable();
            $table->string('bank_acc_no')->nullable();

            $table->string('xero_consumer_key')->nullable();
            $table->string('xero_consumer_secret')->nullable();
            $table->boolean('is_active')->default(TRUE);
            
            $table->mediumText('logo')->nullable();
            $table->integer('tax')->nullable();
            $table->string('acc_no')->nullable();


            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('companies', function(Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations');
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
        Schema::dropIfExists('companies');
    }
}
