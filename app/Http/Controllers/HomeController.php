<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Record;
use App\Models\Round;
use App\Models\Offer;
use App\Models\Notification;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Review;
use App\Models\ChatMessage;
use App\Models\CompanyChoice;
use Carbon\Carbon;
use App\Models\Quote;
use App\Models\Vendor;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'isActive']);
    }

    /**
     * Show the application homepage.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        // Setting up user company choice if doesn't have one.
        if (!isset($user->companyChoice->company_id)) {
            CompanyChoice::updateOrCreate(
                ['user_id'    => $user->id],
                ['company_id' => $user->companies[0]->id]
            );
            $company = Company::find($user->companies[0]->id);
        } else {
            $company = Company::find($user->companyChoice->company_id);
        }

        $firstDay = new Carbon('first day of this month');
        $lastDay = new Carbon('last day of this month');

        if ($user->hasRole(['vendor'])) {
            // $notifications = Notification::where('recipient_id', $user->id)->orderBy('created_at', 'desc')->with(['refType'])->limit(25)->get();

            // Row 2
            if ($user->vendor) {

                $complaints = Record::where('complaint_status', '!=', 'none')
                    ->where('vendor_id', $user->vendor->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(25)
                    ->get();

                $recordArray =  Record::where('vendor_id', $user->vendor->id)
                    ->whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                    ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                    ->whereNotIn('status', ['complete', 'missed', 'uploaded'])
                    ->count();

                $completedArray =  Record::where('vendor_id', $user->vendor->id)
                    ->whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                    ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                    ->whereIn('status', ['complete', 'uploaded'])
                    ->count();

                $missedCount = Record::where('vendor_id', $user->vendor->id)
                    ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
                    ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
                    ->whereIn('status', [Record::MISSED])
                    ->count();
            }
            return view('home', compact('recordArray', 'completedArray', 'complaints', 'company', 'missedCount'));
        } else if ($user->hasRole(['subcontractor'])) {
            // Row 1
            // $notifications = Notification::where('recipient_id', $user->id)->orderBy('created_at', 'desc')->with('refType')->limit(25)->get();

            $recordArray =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereNotIn('status', ['complete', 'missed', 'uploaded'])
                ->whereHas('job', function ($q) use ($user) {
                    $q->whereHas('round', function ($q2) use ($user) {
                        $q2->where('subcontractor_id', $user->subcontractor->id);
                    });
                })
                ->count();

            $completedArray =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereIn('status', ['complete', 'uploaded'])
                ->whereHas('job', function ($q) use ($user) {
                    $q->whereHas('round', function ($q2) use ($user) {
                        $q2->where('subcontractor_id', $user->subcontractor->id);
                    });
                })
                ->count();


            $missedCount =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereIn('status', [Record::MISSED])
                ->whereHas('job', function ($q) use ($user) {
                    $q->whereHas('round', function ($q2) use ($user) {
                        $q2->where('subcontractor_id', $user->subcontractor->id);
                    });
                })
                ->count();


            return view('home', compact('recordArray', 'completedArray', 'company', 'missedCount'));
        } else if ($user->hasRole(['owner', 'admin', 'manager'])) {
            // Row 1
            // Get all User ids in respected company
            // $notifications = Notification::whereHas('recipient', function ($q) use ($company) {
            //     // search user
            //     $q->whereHas('companies', function ($q1)  use ($company) {
            //         $q1->where('companies.id', $company->id);
            //     });
            // })
            //     ->orderBy('created_at', 'desc')->with('refType')->limit(25)->get();

            // Row 3
            // $problemRecords = Record::where('complaint_status', 'raised')
            //     ->orWhereHas('review', function ($q) {
            //         $q->where('rating', '<=', 3);
            //     })
            //     ->with(['job.address', 'job.activeRule'])
            //     ->get();

            // $safetyRecords = Record::where('issues', '!=', null)->with('job')->get();

            $recordArray =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereNotIn('status', ['complete', 'missed', 'uploaded'])
                ->whereHas('job', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                })
                ->count();

            $completedArray =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereIn('status', ['complete', 'uploaded'])
                ->whereHas('job', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                })
                ->count();

            $missedCount =  Record::whereDate('due_date', '>=', $firstDay->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->format('Y-m-d'))
                ->whereIn('status', [Record::MISSED])
                ->whereHas('job', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                })
                ->count();


            $quotes = Quote::where("is_processed", 0)->get()->sortBy("created_at");

            return view('home', compact('recordArray', 'completedArray', "quotes", 'company', 'missedCount'));
        }

        return view('home', compact('company'));
    }
}
