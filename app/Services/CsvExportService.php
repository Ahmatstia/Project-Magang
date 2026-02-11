<?php

namespace App\Services;

use App\Models\Surat;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportService
{
    public function exportToCSV($filters = [])
    {
        $surat = $this->getFilteredData($filters);
        
        $response = new StreamedResponse(function() use ($surat) {
            $handle = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($handle, [
                'NO', 'NOMOR SURAT', 'TANGGAL', 'PERIHAL', 
                'KEPADA', 'KLASIFIKASI', 'KODE', 'ISI RINGKAS',
                'TAHUN', 'COUNTER', 'DIBUAT OLEH', 'TANGGAL DIBUAT'
            ]);
            
            // Data
            $no = 1;
            foreach ($surat as $s) {
                fputcsv($handle, [
                    $no++,
                    $s->nomor_surat,
                    $s->tanggal_surat->format('d/m/Y'),
                    $s->perihal,
                    $s->kepada,
                    $s->klasifikasi->nama ?? '-',
                    $s->klasifikasi->kode ?? '-',
                    $s->isi_ringkas ?? '-',
                    $s->tahun,
                    $s->counter,
                    $s->created_by,
                    $s->created_at->format('d/m/Y H:i'),
                ]);
            }
            
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="surat-keluar-' . date('Y-m-d-His') . '.csv"',
        ]);
        
        return $response;
    }
    
    public function getFilteredData($filters = [])
    {
        $query = Surat::with('klasifikasi')->latest();
        
        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('kepada', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%");
            });
        }
        
        if (isset($filters['klasifikasi_id']) && $filters['klasifikasi_id']) {
            $query->where('klasifikasi_id', $filters['klasifikasi_id']);
        }
        
        if (isset($filters['tahun']) && $filters['tahun']) {
            $query->where('tahun', $filters['tahun']);
        }
        
        return $query->get();
    }
}