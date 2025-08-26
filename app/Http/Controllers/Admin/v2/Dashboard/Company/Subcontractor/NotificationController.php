<?php


namespace App\Http\Controllers\Admin\v2\Dashboard\Company\Subcontractor;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Dashboard\Company\Subcontractor\Job\ManageJobRequest;
use App\Models\Company;
use App\Models\Notification;

class NotificationController extends Controller
{

    public function index(ManageJobRequest $request, Company $company)
    {
        $notifications = Notification::where('recipient_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->with('refType')
            ->limit(25)
            ->get();

        return $notifications;
    }
}
