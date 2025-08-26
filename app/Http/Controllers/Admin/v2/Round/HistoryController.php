<?php

namespace App\Http\Controllers\Admin\v2\Round;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Address;
use App\Models\Revision;
use App\Models\Round;

use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{

    public function index(ManageHistoryRequest $request, Round $round)
    {
        $revisions = Revision::where(function ($q) use ($round) {
            $q->where('revisionable_id', $round->id)->where('revisionable_type', Round::class);
        })
            ->orWhere(function ($q) use ($round) {
                $q->where('revisionable_type', Address::class)
                    ->where('revisionable_id', $round->address_id);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc');

        return DataTables::of($revisions)->toJson();
    }
}
