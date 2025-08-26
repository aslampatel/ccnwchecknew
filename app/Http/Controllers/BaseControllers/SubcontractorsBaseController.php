<?php

namespace App\Http\Controllers\BaseControllers;

use Auth;
use App\Models\Role;
use App\Models\Subcontractor;
use App\Models\SubcontractorInvoice;
use Illuminate\Http\Request;


abstract class SubcontractorsBaseController extends WebAppController
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create a client
        $this->middleware('can:modify,App\Models\Subcontractor')->only(['edit']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // If you need to display subcontractors to other user roles,
        // add more if statements for the roles
        if (Auth::user()->hasRole(['vendor'])) {
            $subcontractors = Auth::user()->vendor->subcontractors;

            // Get all the invites sent by this vendor
            $invites = Auth::user()->vendor->company()->with(['invites' => function ($query) {
                $query->where('inviter_id', Auth::id());
            }])->first()->invites;

            $invites = collect($invites)->unique();

            // Get a collection of roles to be used in the invite form
            $roles = Role::whereIn('name', ['subcontractor'])->get();

            foreach ($subcontractors as $subcontractor) {
                $subcontractor->unpaid_total = 0;
                $subInvoices = SubcontractorInvoice::where('vendor_id', Auth::user()->vendor->id)->where('sub_id', $subcontractor->id)->where('status', 'unpaid')->get();
                foreach ($subInvoices as $invoice) $subcontractor->unpaid_total += $invoice->totalAmount();
            }
        }

        return view('admin.subcontractors.index', compact('subcontractors', 'roles', 'invites'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Subcontractor $subcontractor)
    {
        $userRole = $subcontractor->user->roles()->first();

        $roles = Role::whereIn('name', ['subcontractor'])->get();

        $subInvoices = SubcontractorInvoice::where('sub_id', $subcontractor->id)->orderByDesc('status')->get();
        foreach ($subInvoices as $subInvoice) $subInvoice->subcontractorInvoiceJobRecords;

        // return $subInvoice;
        return view('admin.subcontractors.show', compact('subcontractor', 'userRole', 'roles', 'subInvoices'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Subcontractor $subcontractor)
    {
        $userRole = $subcontractor->user->roles()->first();

        $roles = Role::whereIn('name', ['subcontractor'])->get();

        return view('admin.subcontractors.edit', compact('subcontractor', 'userRole', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Subcontractor $subcontractor)
    {
        // Vendor shouldn't be able to update a subcontractors email
        $data = $request->except('user.email');

        $subcontractor->user()->update($data['user']);

        return redirect()->route('admin.subcontractors.show', $subcontractor)
            ->with('success', trans('messages.subcontractors.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Subcontractor $subcontractor)
    {
        $subcontractor->delete();

        return back()->with('success', trans('messages.subcontractors.actions.deleted'));
    }

    /**
     * Deactivate the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Subcontractor $subcontractor)
    {
        // Deactivate the specified subcontractor
        $subcontractor->deactivate();

        return back()->with('success', trans('messages.subcontractors.actions.deactivated'));
    }

    /**
     * Activate the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function activate(Subcontractor $subcontractor)
    {
        // Activate the specified subcontractor
        $subcontractor->activate();

        return back()->with('success', trans('messages.subcontractors.actions.activated'));
    }
}
