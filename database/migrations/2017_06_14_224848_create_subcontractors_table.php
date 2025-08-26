<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubcontractorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subcontractors', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->integer('vendor_id')->unsigned();
            $table->boolean('is_active')->default(TRUE);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('subcontractors', function(Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')
                                      ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendors')
                                        ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('vendors', function(Blueprint $table) {
        //     $table->dropForeign('subcontractors_user_id_foreign');
        //     $table->dropForeign('subcontractors_vendor_id_foreign');
        // });
        Schema::dropIfExists('subcontractors');
    }
}
