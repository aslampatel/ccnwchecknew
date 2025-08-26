<?php


namespace App\Http\Controllers\Admin\v2\Record;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Record\UpdateRecordStatusRequest;
use App\Models\Record;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function __construct()
    {
        
    }


    public function update(UpdateRecordStatusRequest $request, Record $record)
    {
        $record->fill([
            'status' => $request->input('status', $record->status)
        ]);
        $record->save();


        return response()->json($record, 201);
    }
}