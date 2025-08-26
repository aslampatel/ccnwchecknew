<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;
use App;
use App\Jobs\UpdateInvoice;

class UpdateInvoiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Invoice Status';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $clients = Client::where('auto_invoice', true)->get();
        foreach ($clients as $client) {
            $config = [[
                'oauth' => [
                    'callback'          => 'oob',
                    'consumer_key'      => $client->company->xero_consumer_key,
                    'consumer_secret'   => $client->company->xero_consumer_secret,
                    'rsa_private_key'  => "file://" . storage_path(env('XERO_PRIVATE_KEY')), // TODO: Note the pathing!
                    'rsa_public_key'   => "file://" . storage_path(env('XERO_PUBLIC_KEY')) // TODO: Note the pathing!
                ]
            ]];

            $xero = App::makeWith('XeroPrivate', $config);

            // update the database invoice
            dispatch(new UpdateInvoice($xero));
        }
    }
}
