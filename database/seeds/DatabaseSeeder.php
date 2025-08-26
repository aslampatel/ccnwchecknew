<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory;
use App\Models\Organisation;
use App\Models\Company;
use App\Models\Address;
use App\Models\Role;
use App\Models\User;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Vendor;
use App\Models\Job;
use App\Models\Offer;
use App\Models\Notification;
use Recurr\Transformer\TextTransformer;
use Recurr\Rule;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Seed the roles table
        $this->call(RolesTableSeeder::class);
        // Seed the aworka types
        $this->call(AworkaCategoryTypeDataSeeder::class);
        // Seeder for Clearchoice Nationwide
        $this->call(DummyDataSeeder::class);

        // Full database seeder
        // $this->call(FullDataSeeder::class);

        Artisan::call('passport:install');
        $this->call(OverwriteDataSeeder::class);

    }
}
