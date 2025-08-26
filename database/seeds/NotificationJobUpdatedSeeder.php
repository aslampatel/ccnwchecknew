<?php

use App\Models\NotificationType;
use Illuminate\Database\Seeder;

class NotificationJobUpdatedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        NotificationType::create([
            'name' => 'job updated',
            'ref' => 'job'
        ]);
    }
}
