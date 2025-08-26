<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_user', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('client_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('client_user', function(Blueprint $table) {
            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('client_user', function(Blueprint $table) {
        //     $table->dropForeign('client_user_client_id_foreign');
        //     $table->dropForeign('client_user_user_id_foreign');
        // });
        Schema::dropIfExists('client_user');
    }
}
