<?php

namespace App\Http\Controllers\Admin\v2\Vendor\MCR;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\MCR\ManageMCRRequest;
use App\Models\Vendor;
use App\Services\MCR\AdminExcelMCRService;
use App\Services\MCR\MCRService;
use App\Services\MCR\v2\AdminExcelMCRService as V2AdminExcelMCRService;

class MCRController extends Controller
{
    public function index(ManageMCRRequest $request, Vendor $vendor)
    {
        $mcrService = new MCRService($vendor);

        return $mcrService->getDatatables();
    }


    public function download(ManageMCRRequest $request, Vendor $vendor)
    {
        /**
         * download csv first
         */
        if (!request('version')) {
            $service = new AdminExcelMCRService($vendor, request('period_date'));
        } elseif (request('version') == '2') {
            $service = new V2AdminExcelMCRService($vendor, request('period_date'));
        }
        return $service->getCsv()->download('csv');
    }
}
