<?php

namespace App\Http\Controllers\Admin\v2\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Address;
use App\Models\Revision;
use App\Models\Vendor;

use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{

    public function index(ManageHistoryRequest $request, Vendor $vendor)
    {
        $revisions = Revision::where(function ($q) use ($vendor) {
            $q->where('revisionable_id', $vendor->id)->where('revisionable_type', Vendor::class);
        })
            ->orWhere(function ($q) use ($vendor) {
                $q->where('revisionable_type', Address::class)
                    ->where('revisionable_id', $vendor->address_id);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc');

        return DataTables::of($revisions)->toJson();
    }
}
