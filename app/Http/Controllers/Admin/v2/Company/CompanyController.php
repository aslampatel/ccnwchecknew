<?php

namespace App\Http\Controllers\Admin\v2\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{

    public function index(Request $request)
    {
        $companies = Company::whereIn('organisation_id', auth()->user()->organisations()->pluck('organisations.id'))->get();
        return $companies;
    }
}
