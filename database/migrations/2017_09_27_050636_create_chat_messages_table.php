<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChatMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('vendor_user_id')->unsigned()->nullable();
            $table->string('vendor_name');
            $table->integer('reviewer_user_id')->unsigned()->nullable();
            $table->string('reviewer_name');
            $table->integer('record_id')->unsigned()->nullable();
            $table->string('sender');
            $table->mediumText('message')->nullable();
            $table->dateTime('dateTime')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('chat_messages', function(Blueprint $table) {
            $table->foreign('vendor_user_id')->references('id')->on('users');
            $table->foreign('reviewer_user_id')->references('id')->on('users');
            $table->foreign('record_id')->references('id')->on('records');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chat_messages');
    }
}
