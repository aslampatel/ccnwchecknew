<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

use Carbon\Carbon;
use Auth;

class MonthEndProcessController extends Controller
{
    //
    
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
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole(['vendor', 'subcontractor', 'client-reviewer','manager'])) return redirect('/');

        $user->hasRole(['owner','admin']) ? $access = 'all' : $access = 'limited';

        if ($access == 'all') {
       
            return view('admin.monthendprocess.index');
        }

    }
     /**
     * Send Process to schduler according to command.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function startProcess(Request $request,$type)
    {
        //
        if($type == 'send_email'){
            //Invoice Email Send.
            // ini_set('max_execution_time', '30');
            // set_time_limit(30);
            // Artisan::call('invoice:send');
            // sleep(180);
        }
        elseif($type == 'send_invoice_to_xero'){
            //Invoice Send Xero
            // ini_set('max_execution_time', '30');
            // set_time_limit(30);
            // Artisan::call('send:invoices:xero');
            // sleep(180);
        }
        elseif($type == 'send_vendor_to_xero'){
            //Vendor Invoice Sent
            // ini_set('max_execution_time', '30');
            // set_time_limit(30);
            // Artisan::call('create:invoice:vendor');
            // sleep(180);
        }

        return redirect()->back()->withSuccess('Command successfully run.');
    }

}
