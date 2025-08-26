<?php

namespace App\Http\Controllers\Admin\v2\Jobs\Import;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    //

    public function __construct()
    {
    }


    public function index(Request $request)
    {
        $csv = $request->file('csv_file');
    }
}
