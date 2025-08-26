<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->integer('company_id')->unsigned();
            $table->integer('address_id')->unsigned();
            $table->boolean('is_active')->default(TRUE);

            $table->float('rate')->default(0);
            $table->float('rate_plus')->default(0);
            $table->boolean('gst')->default(false);
            $table->string('abn')->nullable();

            $table->string('aworka_slug')->unique()->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('address_id')->references('id')->on('addresses')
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
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropForeign('vendors_user_id_foreign');
            $table->dropForeign('vendors_company_id_foreign');
            $table->dropForeign('vendors_address_id_foreign');
        });
        Schema::dropIfExists('vendors');
    }
}
