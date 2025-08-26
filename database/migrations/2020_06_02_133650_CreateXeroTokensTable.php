<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateXeroTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('xero_tokens')) {
            Schema::create('xero_tokens', function (Blueprint $table) {
                $table->increments('id');
                $table->text('access_token');
                $table->text('id_token');
                $table->bigInteger('expires_in');
                $table->string('token_type');
                $table->text('refresh_token')->nullable();
                $table->unsignedInteger('company_id')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::dropIfExists('xero_tokens');
    }
}
