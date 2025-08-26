<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invite;
use App\Models\Job;
use App\Models\User;
use App\Models\ClientUser;
use App\Models\Role;
use App\Models\Reviewer;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use App\Models\SubcontractorInvoice;
use App\Models\SubcontractorInvoiceJobRecord;
use App\Models\VendorInvoice;
use App\Models\VendorInvoiceJobRecord;
use App\Models\Subcontractor;
use Carbon\Carbon;
use Auth;
use PDF;
use App\Http\Requests\InviteCreate;
use App\Events\InviteCreated;


class SubcontractorInvoiceController extends Controller
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware('auth');    
    }
    /**
     * Show all of the specified resource in storage.
     *
     * @return view
     */
    public function index(Request $request)
    {
    	// return 'Under construction';
    	// return Subcontractor::find(1)->vendor;

        $user = Auth::user();
        if (!$user->hasRole(['vendor','subcontractor'])) return redirect('/');

        if ($user->hasRole(['vendor'])){
	        $subInvoices = SubcontractorInvoice::where('vendor_id', $user->vendor->id)->limit(100)->orderByDesc('status')->get();
	    }else{
	    	$subInvoices = SubcontractorInvoice::where('sub_id', $user->subcontractor->id)->limit(100)->orderByDesc('status')->get();
	    }

        foreach ($subInvoices as $subInvoice){
        	$subInvoice->subcontractor->user;
            $subInvoice->total = 0;
            $subInvoiceJobRecords = $subInvoice->subcontractorInvoiceJobRecords;
            $subInvoice->no_records = count($subInvoiceJobRecords);
            $subInvoice->no_jobs = count(collect(collect($subInvoiceJobRecords)->pluck('job_id')->all())->unique()->values());
            $subInvoice->month = Carbon::parse($subInvoice->created_date)->format('F - Y');
            foreach($subInvoiceJobRecords as $subInvoiceJobRecord){
                $subInvoice->total +=  $subInvoiceJobRecord->total;
            }
        }


        // return $subInvoices;

        return view('admin.subcontractorInvoices.index', compact('subInvoices'));
    }   
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function show($subInvoiceId, Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole(['vendor','subcontractor'])) return redirect('/');

        $subInvoice = SubcontractorInvoice::find($subInvoiceId);
        if (!isset($subInvoice)) return redirect()->back()->withErrors(['You do not have access to this invoice.']);

        // Auth protection
        if ($user->hasRole('vendor')){
            if ($user->vendor->id != $subInvoice->vendor_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $subInvoice->vendor->user;
        $subInvoice->subcontractorInvoiceJobRecords;

        foreach($subInvoice->subcontractorInvoiceJobRecords as $subInvoiceJobRecord){
            $subInvoiceJobRecord->job;
            $subInvoiceJobRecord->job->address;
        }
        // return $subInvoice;

        return view('admin.subcontractorInvoices.show', compact('subInvoice'));
    }  
 
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function paid($subInvoiceId, Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('vendor')) return redirect('/');
        $subInvoice = SubcontractorInvoice::find($subInvoiceId);
        if (!isset($subInvoice)) return redirect()->back()->withErrors(['You do not have access to this invoice.']);

        // Auth protection
        if ($user->hasRole('vendor')){
            if ($user->vendor->id != $subInvoice->vendor_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        if ($subInvoice->status == 'unpaid'){
        	$subInvoice->status = 'paid';
        }else{
        	$subInvoice->status = 'unpaid';
        }

        $subInvoice->save();
        
        return redirect()->back()->withSuccess('Status successfully changed.');

    }	
 

}
