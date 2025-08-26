<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notification_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name'); 
            $table->string('ref'); // round, job
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('recipient_id')->unsigned()->nullable();
            $table->mediumText('message')->nullable();
            $table->boolean('read')->default(false);
            $table->integer('notification_type_id')->unsigned()->nullable();
            $table->integer('ref_id')->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('notifications', function(Blueprint $table) {
            $table->foreign('recipient_id')->references('id')->on('users');
            $table->foreign('notification_type_id')->references('id')->on('notification_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('notifications', function(Blueprint $table) {
        //     $table->dropForeign('recipient_id_foreign');
        // });
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('notification_types');
    }
}
