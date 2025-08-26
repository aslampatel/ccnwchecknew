<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRevisionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // This one updates a migration from the Revisionable package
        Schema::create('revisions', function (Blueprint $table) {

            // Don't know why i had to add this in. But it works :/ 
            // might need to run some kinda of revisionable console command?
            $table->string('revisionable_type')->nullable();
            $table->integer('revisionable_id')->nullable();
            $table->integer('user_id')->nullable();

            $table->string('key')->nullable();
            $table->longText('new_value')->nullable();
            $table->longText('old_value')->nullable();
            $table->text('notes')->nullable();
            $table->string('context')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('revisions');

        // Schema::table('revisions', function($table) {
        //     $table->dropColumn('notes');
        //     $table->dropColumn('context');
        // });
    }
}
