<?php

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Faker\Factory;

class OverwriteDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	$faker = Factory::create();

       // TODO: Remove this on production!
        DB::table('oauth_clients')->where('id',2)->update(['secret'=>'LVeyhoJgtjIPEPEANGFEKJO7Q0WMcC3janj6QHTb']);

     //    // Setting up constant User
     //    User::where('id', 71)->update(['email' => 'vendor@2mm.io', 'password' => \Hash::make('secret')]);
     //    DB::table('company_user')->where('id',1)->update(['user_id' => 71, 'is_active' => 1]);

     //    // Altering Round, Job and Record data for Testing.
     //    DB::table('rounds')->whereIn('id', [1,2,3,4])->update(['vendor_id' => 1]);
     //    $rounds = DB::table('rounds')->where('vendor_id', 1)->get();
     //    foreach ($rounds as $round){
     //    	$jobs = DB::table('jobs')->where('round_id', $round->id)->get();
     //    	foreach($jobs as $job){
     //    		DB::table('frequency_rule_job')->where('job_id', $job->id)->delete();
     //    		DB::table('frequency_rule_job')->insert([
     //    			'job_id' => $job->id,
     //    			'frequency_rule_id' => 1,
     //    			'effective_from' => '2017-02-02'
    	// 		]);
     //    		DB::table('records')->insert([
     //    			'job_id' => $job->id,
     //    			'vendor_id' => 1,
     //    			'price'=>'9000',
     //    			'due_date' => '2018-06-23'
    	// 		]);
     //    	}
     //    }

        // Adding in Notification Data for user 
        DB::table('notification_types')->insert([
        	['name' => 'receive round offer', 'ref' => 'round'],
        	['name' => 'receive job offer', 'ref' => 'job'],
        	['name' => 'job is overdue', 'ref' => 'job'],
        	['name' => 'assigned a round', 'ref' => 'round'],
        	['name' => 'assigned a job', 'ref' => 'job']
        ]);

     //    DB::table('notifications')->insert([
     //    	['recipient_id' => 71, 'message' => $faker->sentence(10, true), 'notification_type_id' => 1, 'ref_id' => 1],
     //    	['recipient_id' => 71, 'message' => $faker->sentence(10, true), 'notification_type_id' => 2, 'ref_id' => 1],
     //    	['recipient_id' => 71, 'message' => $faker->sentence(10, true), 'notification_type_id' => 3, 'ref_id' => 1],
     //    	['recipient_id' => 71, 'message' => $faker->sentence(10, true), 'notification_type_id' => 4, 'ref_id' => 1],
     //    	['recipient_id' => 71, 'message' => $faker->sentence(10, true), 'notification_type_id' => 5, 'ref_id' => 1]
    	// ]);
    }
}
