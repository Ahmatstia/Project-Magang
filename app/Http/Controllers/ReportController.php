<?php

namespace App\Http\Controllers;

use App\Services\ExportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    public function index()
    {
        $tahun = request('tahun', date('Y'));

        $monthlyReport = $this->exportService->generateMonthlyReport($tahun);
        $klasifikasiReport = $this->exportService->generateKlasifikasiReport($tahun);
        $backups = $this->exportService->getBackupList();

        return view('report.index', compact('monthlyReport', 'klasifikasiReport', 'backups', 'tahun'));
    }

    public function monthly()
    {
        $tahun = request('tahun', date('Y'));
        $report = $this->exportService->generateMonthlyReport($tahun);
        return response()->json($report);
    }

    public function klasifikasi()
    {
        $tahun = request('tahun', date('Y'));
        $report = $this->exportService->generateKlasifikasiReport($tahun);
        return response()->json($report);
    }
}
