<?php

namespace App\Http\Controllers\Admin\v2\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct()
    {
    }


    public function entities(Request $request, Client $client)
    {
        $entities = $client->entities()->get();
        return $entities;
    }
}
