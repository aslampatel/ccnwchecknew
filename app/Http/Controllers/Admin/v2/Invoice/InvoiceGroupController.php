<?php

namespace App\Http\Controllers\Admin\v2\Invoice;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\InvoiceGroup\ManageInvoiceGroupRequest;
use App\Services\Invoice\InvoiceIndexQueryService;
use Carbon\Carbon;

class InvoiceGroupController extends Controller
{

    public function store(ManageInvoiceGroupRequest $request)
    {
        $datas = collect();

        $maxDate = Carbon::parse(request('max_date'));
        $curMonth = $startDate = $maxDate->copy()->subMonths(6)->startOfMonth();

        while ($curMonth < $maxDate) {

            $service = new InvoiceIndexQueryService(auth()->user()->hasRole('client-admin') ? auth()->user()->clientUser->client_id : null);
            $data = $service->get($curMonth);



            $datas->push($data);

            $curMonth = $curMonth->addMonth();
        }

        return response()->json($datas, 201);
    }
}
