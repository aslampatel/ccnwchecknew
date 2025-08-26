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
use App\Models\VendorInvoice;
use App\Models\VendorInvoiceJobRecord;
use Carbon\Carbon;
use Auth;
use PDF;
use App\Http\Requests\InviteCreate;
use App\Events\InviteCreated;

class VendorInvoiceController extends Controller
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
        $user = Auth::user();
        if (!$user->hasRole('vendor')) return redirect('/');
        $vendorInvoices = VendorInvoice::where('vendor_id', $user->vendor->id)->get();

        foreach ($vendorInvoices as $vendorInvoice){
            $vendorInvoice->total = 0;
            $vendorInvoiceJobRecords = $vendorInvoice->vendorInvoiceJobRecords;
            $vendorInvoice->no_records = count($vendorInvoiceJobRecords);
            $vendorInvoice->no_jobs = count(collect(collect($vendorInvoiceJobRecords)->pluck('job_id')->all())->unique()->values());
            $vendorInvoice->month = Carbon::parse($vendorInvoice->created_date)->format('F - Y');
            foreach($vendorInvoiceJobRecords as $vendorInvoiceJobRecord){
                $vendorInvoice->total +=  $vendorInvoiceJobRecord->total;
            }
        }

        return view('admin.vendorInvoices.index', compact('vendorInvoices'));
    }   
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function show($vendorInvoiceId, Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('vendor')) return redirect('/');
        $vendorInvoice = VendorInvoice::find($vendorInvoiceId);
        if (!isset($vendorInvoice)) return redirect()->back()->withErrors(['You do not have access to this invoice.']);

        // Auth protection
        if ($user->hasRole('vendor')){
            if ($user->vendor->id != $vendorInvoice->vendor_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $vendorInvoice->vendor->user;
        $vendorInvoice->vendorInvoiceJobRecords;
        foreach($vendorInvoice->vendorInvoiceJobRecords as $vendorInvoiceJobRecord){
            $vendorInvoiceJobRecord->job;
            $vendorInvoiceJobRecord->job->address;
        }

        // return $vendorInvoice;

        return view('admin.vendorInvoices.show', compact('vendorInvoice'));
    }  

    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function pos($vendorInvoiceId, Request $request)
    {
        $user = Auth::user();
        $input = $request->all();

        if (!$user->hasRole('vendor')) return redirect('/');
        $vendorInvoice = VendorInvoice::find($vendorInvoiceId);
        if (!isset($vendorInvoice)) return redirect()->back()->withErrors(['You do not have access to this invoice.']);

        // Auth protection
        if ($user->hasRole('vendor')){
            if ($user->vendor->id != $vendorInvoice->vendor_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $vendorInvoice->vendor->user;
        $vendorInvoice->vendor->address; //new 23-10-17
        $vendorInvoice->vendorInvoiceJobRecords;
        foreach($vendorInvoice->vendorInvoiceJobRecords as $vendorInvoiceJobRecord){
            $vendorInvoiceJobRecord->job;
            $vendorInvoiceJobRecord->job->address;
        }

        if (isset($input['type'])) return view('admin.vendorInvoices.pos', compact('vendorInvoice'));
        $pdf = PDF::loadView('admin.vendorInvoices.pos', compact('vendorInvoice'));
        return $pdf->download('pos.pdf');
    }   
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function print($vendorInvoiceId, Request $request)
    {
        $user = Auth::user();
        $input = $request->all();

        if (!$user->hasRole('vendor')) return redirect('/');
        $vendorInvoice = VendorInvoice::find($vendorInvoiceId);
        if (!isset($vendorInvoice)) return redirect()->back()->withErrors(['You do not have access to this invoice.']);

        // Auth protection
        if ($user->hasRole('vendor')){
            if ($user->vendor->id != $vendorInvoice->vendor_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $vendorInvoice->vendor->user;
        $vendorInvoice->vendor->address; //new 23-10-17
        $vendorInvoice->vendorInvoiceJobRecords;
        foreach($vendorInvoice->vendorInvoiceJobRecords as $vendorInvoiceJobRecord){
            $vendorInvoiceJobRecord->job;
            $vendorInvoiceJobRecord->job->address;
        }

        if (isset($input['type'])) return view('admin.vendorInvoices.print', compact('vendorInvoice'));
        $pdf = PDF::loadView('admin.vendorInvoices.print', compact('vendorInvoice'));
        return $pdf->download('vendor_invoice.pdf');
    }	
 

}
