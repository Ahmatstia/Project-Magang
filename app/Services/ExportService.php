<?php

namespace App\Services;

use App\Models\Surat;
use App\Models\Klasifikasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExportService
{
    protected $csvExport;
    
    public function __construct(CsvExportService $csvExport)
    {
        $this->csvExport = $csvExport;
    }
    
    /**
     * GENERATE LAPORAN BULANAN
     */
    public function generateMonthlyReport($tahun)
    {
        $report = [];
        
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $count = Surat::whereYear('tanggal_surat', $tahun)
                ->whereMonth('tanggal_surat', $bulan)
                ->count();
            
            $report[] = [
                'bulan' => Carbon::create()->month($bulan)->format('F'),
                'bulan_singkat' => Carbon::create()->month($bulan)->format('M'),
                'bulan_angka' => $bulan,
                'jumlah' => $count
            ];
        }
        
        return $report;
    }
    
    /**
     * GENERATE LAPORAN PER KLASIFIKASI
     */
    public function generateKlasifikasiReport($tahun)
    {
        $klasifikasis = Klasifikasi::withCount(['surat' => function ($query) use ($tahun) {
            $query->whereYear('tanggal_surat', $tahun);
        }])->get();
        
        $report = [];
        foreach ($klasifikasis as $k) {
            $report[] = [
                'id' => $k->id,
                'nama' => $k->nama,
                'kode' => $k->kode,
                'prefix' => $k->prefix,
                'jumlah' => $k->surat_count
            ];
        }
        
        return $report;
    }
    
    /**
     * GET FILTERED DATA
     */
    public function getFilteredData($filters = [])
    {
        return $this->csvExport->getFilteredData($filters);
    }
    
    /**
     * EXPORT KE PDF
     */
    public function exportToPDF($filters = [])
    {
        $surat = $this->csvExport->getFilteredData($filters);
        $filename = 'surat-keluar-' . date('Y-m-d-His') . '.pdf';
        
        $data = [
            'surat' => $surat,
            'tanggal_export' => now()->format('d/m/Y H:i'),
            'total' => $surat->count(),
            'filters' => $filters
        ];
        
        $pdf = Pdf::loadView('exports.surat-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download($filename);
    }
    
    /**
     * EXPORT KE CSV
     */
    public function exportToCSV($filters = [])
    {
        return $this->csvExport->exportToCSV($filters);
    }
}