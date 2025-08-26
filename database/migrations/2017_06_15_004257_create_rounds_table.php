<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRoundsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rounds', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('status')->default('new');
            $table->integer('company_id')->unsigned();
            $table->integer('address_id')->unsigned();
            $table->integer('vendor_id')->unsigned()->nullable();
            $table->integer('subcontractor_id')->unsigned()->nullable();
            $table->integer('subcontractor_share')->decimal()->nullable();
            $table->integer('vendor_sort_id')->unsigned()->default(9000);
            $table->integer('subcontractor_sort_id')->unsigned()->default(9000);

            // TODO::not sure if this works
            $table->string('aworka_slug')->unique()->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('rounds', function(Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('address_id')->references('id')->on('addresses');
            $table->foreign('vendor_id')->references('id')->on('vendors');
            $table->foreign('subcontractor_id')->references('id')->on('subcontractors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('rounds', function(Blueprint $table) {
        //     $table->dropForeign('rounds_company_id_foreign');
        //     $table->dropForeign('rounds_address_id_foreign');
        //     $table->dropForeign('rounds_vendor_id_foreign');
        //     $table->dropForeign('rounds_subcontractor_id_foreign');
        // });

        Schema::dropIfExists('rounds');
    }
}
