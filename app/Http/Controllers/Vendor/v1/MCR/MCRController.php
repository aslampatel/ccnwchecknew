<?php

namespace App\Http\Controllers\Vendor\v1\MCR;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\MCR\DownloadMCRRequest;
use App\Http\Requests\Vendor\MCR\ManageMCRRequest;
use App\Models\Vendor;
use App\Services\MCR\ExcelMCRService;
use App\Services\MCR\MCRService;
use App\Services\MCR\v2\ExcelMCRService as V2ExcelMCRService;

class MCRController extends Controller
{
    public function index(ManageMCRRequest $request, Vendor $vendor)
    {
        $mcrService = new MCRService($vendor);

        return $mcrService->getDatatables();
    }


    public function download(DownloadMCRRequest $request, Vendor $vendor)
    {
        if (!request('version')) {
            $service = new ExcelMCRService($vendor, request('period_date'));
        } elseif (request('version') == '2') {
            $service = new V2ExcelMCRService($vendor, request('period_date'));
        }
        return $service->getCsv()->download('csv');
    }
}
