<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\CompanyProfile;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function services()
    {
        $services = Service::orderBy('category')->orderBy('title')->get();

        $pdf = Pdf::loadView('admin.reports.services', [
            'services' => $services,
            'profile' => CompanyProfile::current(),
            'printedAt' => now()->format('d-m-Y H:i'),
            'admin' => session('admin_name'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-layanan.pdf');
    }
}
