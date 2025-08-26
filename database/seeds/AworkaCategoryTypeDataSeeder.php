<?php

use Illuminate\Database\Seeder;
use App\Models\AworkaCategoryType;

class AworkaCategoryTypeDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       
        $lines = array_map('str_getcsv', file(storage_path('/Aworka_Tasks.csv')));
       
        // // Create a user
        foreach($lines as $line ){
            if ($line[1] == 'External/Internal'){
                continue;
            }
            $aworka = AworkaCategoryType::create([
                'aworka_task' => $line[0],
                'aworka_type'  => (trim($line[1])=='Internal') ? 'Inside' : 'Outside',
                
            ]);
        }
       
    }
}
