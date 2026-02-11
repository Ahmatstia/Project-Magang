<?php

namespace App\Exports;

use App\Models\Surat;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Type;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpoutExcelExportService
{
    public function exportToExcel($filters = [])
    {
        $surat = $this->getFilteredData($filters);
        $filename = 'surat-keluar-' . date('Y-m-d-His') . '.xlsx';
        
        $response = new StreamedResponse(function() use ($surat) {
            $writer = WriterEntityFactory::createXLSXWriter();
            $writer->openToBrowser('php://output');
            
            // Header
            $headers = [
                'NO', 'NOMOR SURAT', 'TANGGAL', 'PERIHAL', 
                'KEPADA', 'KLASIFIKASI', 'KODE', 'ISI RINGKAS',
                'TAHUN', 'COUNTER', 'DIBUAT OLEH', 'TANGGAL DIBUAT'
            ];
            
            $headerRow = WriterEntityFactory::createRowFromArray($headers);
            $writer->addRow($headerRow);
            
            // Data
            $no = 1;
            foreach ($surat as $s) {
                $row = WriterEntityFactory::createRowFromArray([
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
                $writer->addRow($row);
            }
            
            $writer->close();
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
        
        return $response;
    }
    
    private function getFilteredData($filters = [])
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