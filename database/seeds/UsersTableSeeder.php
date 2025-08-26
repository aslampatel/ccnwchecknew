<?php

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get the owner role
        $owner = Role::where('name', 'owner')->first();
        // Create a user
        $user = User::create([
          'first_name' => 'Nizar',
          'last_name'  => 'El Berjawi',
          'email'      => 'nizar@twomatesmedia.com.au',
          'phone'      => '123456789',
          'password'   => bcrypt('secret'),
          'is_active'  => true,
        ]);

        // Attach the role to the user
        $user->attachRole($owner);
    }
}
