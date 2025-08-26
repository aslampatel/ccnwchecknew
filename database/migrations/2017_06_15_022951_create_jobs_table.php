 <?php

    use Illuminate\Support\Facades\Schema;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Database\Migrations\Migration;

    class CreateJobsTable extends Migration
    {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::create('jobs', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('entity_id')->unsigned()->nullable();
                $table->integer('round_id')->unsigned()->nullable();
                $table->integer('company_id')->unsigned();
                $table->integer('address_id')->unsigned();
                $table->integer('vendor_id')->unsigned()->nullable();
                $table->date('first_service_date');
                $table->string('name');
                $table->string('price')->nullable();
                $table->string('type');
                $table->string('status')->default('active');
                $table->text('notes')->nullable();
                $table->integer('vendor_sort_id')->unsigned()->default(9000);
                $table->integer('subcontractor_sort_id')->unsigned()->default(9000);
                $table->integer('job_type_id')->unsigned()->nullable();
                $table->boolean('auto_complete')->nullable()->default(0);

                // TODO::not sure if this works
                $table->string('aworka_slug')->nullable();

                $table->softDeletes();
                $table->timestamps();
            });

            Schema::table('jobs', function (Blueprint $table) {
                $table->foreign('entity_id')->references('id')->on('entities');
                $table->foreign('round_id')->references('id')->on('rounds');
                $table->foreign('address_id')->references('id')->on('addresses');
                $table->foreign('company_id')->references('id')->on('companies');
                $table->foreign('vendor_id')->references('id')->on('vendors');
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            // Schema::table('jobs', function(Blueprint $table) {
            //     $table->dropForeign('jobs_entity_id_foreign');
            //     $table->dropForeign('jobs_round_id_foreign');
            //     $table->dropForeign('jobs_address_id_foreign');
            //     $table->dropForeign('jobs_company_id_foreign');
            //     $table->dropForeign('jobs_vendor_id_foreign');
            // });
            Schema::dropIfExists('jobs');
        }
    }
