<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyInviteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_invite', function(Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('invite_id')->unsigned();
        });

        Schema::table('company_invite', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('invite_id')->references('id')->on('invites')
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
        Schema::table('company_invite', function(Blueprint $table) {
            $table->dropForeign('company_invite_company_id_foreign');
            $table->dropForeign('company_invite_invite_id_foreign');
        });
        Schema::dropIfExists('company_invite');
    }
}
