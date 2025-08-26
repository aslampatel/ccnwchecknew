<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;


class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dt = Carbon::now();

        $owner = Role::create([
            'name'          => 'owner',
            'display_name'  => 'Organisation Owner',
            'description'   => 'The owner of this organisation',
        ]);

        $admin = Role::create([
            'name'          => 'admin',
            'display_name'  => 'Organisation Administrator',
            'description'   => 'An administrator of this organisation',
        ]);

        $manager = Role::create([
            'name'          => 'manager',
            'display_name'  => 'Company Manager',
            'description'   => 'A manager of this company',
        ]);

        $vendor = Role::create([
            'name'          => 'vendor',
            'display_name'  => 'Vendor',
            'description'   => 'A vendor working for a company',
        ]);

        $subcontractor = Role::create([
            'name'          => 'subcontractor',
            'display_name'  => 'Subcontractor',
            'description'   => 'A subcontractor hired by the vendor',
        ]);

        $clientAdmin = Role::create([
            'name' => 'client-admin',
            'display_name' => 'Client Admin',
            'description' => 'An administrator of the client',
        ]);

        $reviewer = Role::create([
            'name' => 'client-reviewer',
            'display_name' => 'Client Reviewer',
            'description' => 'A client reviewer working for a client',
        ]);


        // User
        DB::table('users')->insert(array(
            ['email' => 'owner@ccnw.com.au', 'password' => \Hash::make('secret'), 'is_active' => 1, 'created_at' => $dt,'updated_at' => $dt, 'first_name' => 'own', 'last_name' => 'er'], 
            ['email' => 'admin@ccnw.com.au', 'password' => \Hash::make('secret'), 'is_active' => 1, 'created_at' => $dt,'updated_at' => $dt, 'first_name' => 'ad', 'last_name' => 'min'], 
            ['email' => 'manager@ccnw.com.au',  'password' => \Hash::make('secret'), 'is_active' => 1,  'created_at' => $dt, 'updated_at' => $dt,  'first_name' => 'man',   'last_name' => 'ager'],
            ['email' => 'vendor@ccnw.com.au',   'password' => \Hash::make('secret'), 'is_active' => 1,  'created_at' => $dt, 'updated_at' => $dt,  'first_name' => 'ven',    'last_name' => 'dor'],
            ['email' => 'subcontractor@ccnw.com.au',   'password' => \Hash::make('secret'), 'is_active' => 1,  'created_at' => $dt, 'updated_at' => $dt,  'first_name' => 'sub',    'last_name' => 'contractor'],
            ['email' => 'ca@ccnw.com.au',   'password' => \Hash::make('secret'), 'is_active' => 1,  'created_at' => $dt, 'updated_at' => $dt,  'first_name' => 'client',    'last_name' => 'admin'],
            ['email' => 'reviewer@ccnw.com.au',   'password' => \Hash::make('secret'), 'is_active' => 1,  'created_at' => $dt, 'updated_at' => $dt,  'first_name' => 'review',    'last_name' => 'er'],
            )
        );


        User::find(1)->attachRole($owner);
        User::find(2)->attachRole($admin);
        User::find(3)->attachRole($manager);
        User::find(4)->attachRole($vendor);
        User::find(5)->attachRole($subcontractor);
        User::find(6)->attachRole($clientAdmin);
        User::find(7)->attachRole($reviewer);

    }
}
