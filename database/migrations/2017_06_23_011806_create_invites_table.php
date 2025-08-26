<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInvitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invites', function (Blueprint $table) {
            $table->increments('id');
            $table->string('token')->index();
            $table->string('email');
            $table->integer('user_id')->unsigned()->nullable();
            $table->integer('inviter_id')->unsigned()->nullable();
            $table->integer('role_id')->unsigned()->nullable();
            $table->text('message')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('invites', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('inviter_id')->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('role_id')->references('id')->on('roles')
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
        Schema::table('invites', function(Blueprint $table) {
            $table->dropForeign('invites_user_id_foreign');
            $table->dropForeign('invites_inviter_id_foreign');
            $table->dropForeign('invites_role_id_foreign');
        });

        Schema::dropIfExists('invites');
    }
}
