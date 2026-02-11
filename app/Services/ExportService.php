<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class ExportService
{
    protected $csvExport;
    
    public function __construct(CsvExportService $csvExport)
    {
        $this->csvExport = $csvExport;
    }
    
    public function exportToExcel($filters = [])
    {
        // Excel = CSV (bisa dibuka Excel)
        return $this->csvExport->exportToCSV($filters);
    }
    
    public function exportToPDF($filters = [])
    {
        $surat = $this->csvExport->getFilteredData($filters);
        $filename = 'surat-keluar-' . date('Y-m-d-His') . '.pdf';
        
        $data = [
            'surat' => $surat,
            'tanggal_export' => now()->format('d/m/Y H:i'),
            'total' => $surat->count(),
        ];
        
        $pdf = Pdf::loadView('exports.surat-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download($filename);
    }
    
    public function exportToCSV($filters = [])
    {
        return $this->csvExport->exportToCSV($filters);
    }
}