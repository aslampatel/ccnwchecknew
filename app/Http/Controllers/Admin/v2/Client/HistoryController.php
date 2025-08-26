<?php

namespace App\Http\Controllers\Admin\v2\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Address;
use App\Models\Client;
use App\Models\Revision;

use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{

    public function index(ManageHistoryRequest $request, Client $client)
    {
        $revisions = Revision::where(function ($q) use ($client) {
            $q->where('revisionable_id', $client->id)->where('revisionable_type', Client::class);
        })
            ->orWhere(function ($q) use ($client) {
                $q->where('revisionable_type', Address::class)
                    ->where('revisionable_id', $client->address_id);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc');

        return DataTables::of($revisions)->toJson();
    }
}
