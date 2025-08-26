<?php

namespace App\Http\Controllers\Admin\v2;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Revision;


class HistoryController extends Controller
{
    public function destroy(ManageHistoryRequest $request, Revision $revision)
    {
        if (empty($revision->context)) return response()->json(['message' => 'Not Deleted'], 403);

        $revision->delete();

        return back()->with('success', trans('messages.clients.actions.unrevised'));
    }
}
