<?php

namespace App\Services;

use App\Models\Surat;
use Illuminate\Support\Facades\Response;

class CsvExportService
{
    /**
     * Get filtered data
     */
    public function getFilteredData($filters = [])
    {
        $query = Surat::with('klasifikasi');
        
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('nomor_surat', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('perihal', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('kepada', 'like', '%' . $filters['search'] . '%');
            });
        }
        
        if (!empty($filters['klasifikasi_id'])) {
            $query->where('klasifikasi_id', $filters['klasifikasi_id']);
        }
        
        if (!empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }
        
        return $query->orderBy('created_at', 'desc')->get();
    }
    
    /**
     * Export ke CSV
     */
    public function exportToCSV($filters = [])
    {
        $surat = $this->getFilteredData($filters);
        
        $filename = 'surat-keluar-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // Header CSV
        fputcsv($handle, [
            'No',
            'Nomor Surat',
            'Tanggal',
            'Klasifikasi',
            'Kode',
            'Perihal',
            'Kepada',
            'Isi Ringkas',
            'Dibuat Oleh',
            'Tanggal Input'
        ], ',', '"');
        
        // Data
        $no = 1;
        foreach ($surat as $s) {
            fputcsv($handle, [
                $no++,
                $s->nomor_surat,
                $s->tanggal_surat->format('d/m/Y'),
                $s->klasifikasi->nama ?? '-',
                $s->klasifikasi->kode ?? '-',
                $s->perihal,
                $s->kepada,
                $s->isi_ringkas,
                $s->created_by,
                $s->created_at->format('d/m/Y H:i')
            ], ',', '"');
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return Response::make($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}