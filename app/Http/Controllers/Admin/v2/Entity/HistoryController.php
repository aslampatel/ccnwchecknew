<?php

namespace App\Http\Controllers\Admin\v2\Entity;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Address;
use App\Models\Entity;
use App\Models\Revision;

use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{

    public function index(ManageHistoryRequest $request, Entity $entity)
    {
        $revisions = Revision::where(function ($q) use ($entity) {
            $q->where('revisionable_id', $entity->id)->where('revisionable_type', Entity::class);
        })
            ->orWhere(function ($q) use ($entity) {
                $q->where('revisionable_type', Address::class)
                    ->where('revisionable_id', $entity->address_id);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc');

        return DataTables::of($revisions)->toJson();
    }
}
