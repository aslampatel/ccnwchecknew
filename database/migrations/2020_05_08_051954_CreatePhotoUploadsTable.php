<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePhotoUploadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (!Schema::hasTable('photo_uploads')) {
            Schema::create('photo_uploads', function (Blueprint $table) {
                $table->increments('id');
                $table->string('key');
                $table->string('url');
                $table->bigInteger('taken_at_ts')->nullable();
                $table->dateTime('taken_at')->nullable();
                $table->string('photoable_type');
                $table->unsignedInteger('photoable_id');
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
        Schema::dropIfExists('photo_uploads');
    }
}
