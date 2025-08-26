<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateXeroCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('xero_codes')) {
            Schema::create('xero_codes', function (Blueprint $table) {
                $table->increments('id');
                $table->string('code');
                $table->string('scope');
                $table->string('state');
                $table->string('session_state');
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
        Schema::dropIfExists('xero_codes');
    }
}
