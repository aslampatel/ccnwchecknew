<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Entity;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroContactService;
use Illuminate\Console\Command;

class SyncXeroContacts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:xero:contacts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $xeroAuthService = new XeroAuthentication;
        $xeroToken = XeroToken::latest()->first();
        // always refresh token per client
        $xeroToken = $xeroAuthService->generateNewAccessToken($xeroToken);

        $clients = Client::where('is_active','1')
            ->WhereIN('id',['942','1228','1229','1231','1232'])
            // ->where('auto_invoice', true) 
            // ->whereNotNull('xero_contact_id')
            // ->whereNull('xero_contact_id')
            ->orderBy('id','desc')
            ->get();

        foreach ($clients as $client) {
            $this->info('clietns id - :'.$client->id);
            $xeroContact = new XeroContactService($client, null, $xeroToken, $client->company);
            // $this->info('clietns id - :'. json_encode($xeroContact));
            $contact     = $xeroContact->updateContact();
            $this->info('clietns id - :'. json_encode($contact));
            sleep(1);
        }
        
        $entities = Entity::whereNotNull('xero_contact_id')->get();

        foreach ($entities as $entity) {
            $xeroContact = new XeroContactService($entity->client, $entity, $xeroToken, $entity->client->company);
            $contact = $xeroContact->updateContact();
            sleep(1);
        }
    }
}
