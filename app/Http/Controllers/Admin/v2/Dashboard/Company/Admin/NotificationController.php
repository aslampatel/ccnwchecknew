<?php


namespace App\Http\Controllers\Admin\v2\Dashboard\Company\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Dashboard\Company\Admin\Job\ManageJobRequest;
use App\Models\Company;
use App\Models\Notification;

class NotificationController extends Controller
{

    public function index(ManageJobRequest $request, Company $company)
    {
        $notifications = Notification::whereHas('recipient', function ($q) use ($company) {
            // search user
            $q->whereHas('companies', function ($q1)  use ($company) {
                $q1->where('companies.id', $company->id);
            });
        })
            ->orderBy('created_at', 'desc')->with('refType')->limit(25)->get();

        return $notifications;
    }
}
