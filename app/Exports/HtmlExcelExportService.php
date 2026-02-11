<?php

namespace App\Exports;

use App\Models\Surat;
use Symfony\Component\HttpFoundation\Response;

class HtmlExcelExportService
{
    public function exportToExcel($filters = [])
    {
        $surat = $this->getFilteredData($filters);
        $filename = 'surat-keluar-' . date('Y-m-d-His') . '.xlsx';
        
        $html = $this->generateHtml($surat);
        
        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
            'Pragma' => 'public',
        ]);
    }
    
    private function generateHtml($surat)
    {
        $no = 1;
        $rows = '';
        
        foreach ($surat as $s) {
            $rows .= '<tr>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . $no++ . '</td>
                <td style="border:1px solid #000; padding:6px;">' . $s->nomor_surat . '</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . $s->tanggal_surat->format('d/m/Y') . '</td>
                <td style="border:1px solid #000; padding:6px;">' . $s->perihal . '</td>
                <td style="border:1px solid #000; padding:6px;">' . $s->kepada . '</td>
                <td style="border:1px solid #000; padding:6px;">' . ($s->klasifikasi->nama ?? '-') . '</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . ($s->klasifikasi->kode ?? '-') . '</td>
                <td style="border:1px solid #000; padding:6px;">' . ($s->isi_ringkas ?? '-') . '</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . $s->tahun . '</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . $s->counter . '</td>
                <td style="border:1px solid #000; padding:6px;">' . $s->created_by . '</td>
                <td style="border:1px solid #000; padding:6px; text-align:center;">' . $s->created_at->format('d/m/Y H:i') . '</td>
            </tr>';
        }
        
        $html = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office" 
              xmlns:x="urn:schemas-microsoft-com:office:excel" 
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <title>Export Surat Keluar</title>
            <style>
                * { font-family: Arial, sans-serif; }
                h2 { color: #2C3E50; margin-bottom: 5px; }
                h4 { color: #7F8C8D; margin-top: 0; font-weight: normal; }
                table { border-collapse: collapse; width: 100%; }
                th { 
                    background-color: #2C3E50; 
                    color: white; 
                    padding: 10px; 
                    border: 1px solid #000;
                    text-align: center;
                    font-weight: bold;
                }
                td { border: 1px solid #000; padding: 6px; }
                .footer { 
                    margin-top: 20px; 
                    text-align: right; 
                    color: #7F8C8D;
                    font-style: italic;
                }
            </style>
        </head>
        <body>
            <h2 style="text-align:center;">LAPORAN SURAT KELUAR</h2>
            <h4 style="text-align:center;">Dinas Perindustrian dan Perdagangan</h4>
            <h4 style="text-align:center; margin-bottom:20px;">Tanggal Export: ' . date('d/m/Y H:i:s') . '</h4>
            
            <table border="1">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NOMOR SURAT</th>
                        <th>TANGGAL</th>
                        <th>PERIHAL</th>
                        <th>KEPADA</th>
                        <th>KLASIFIKASI</th>
                        <th>KODE</th>
                        <th>ISI RINGKAS</th>
                        <th>TAHUN</th>
                        <th>COUNTER</th>
                        <th>DIBUAT OLEH</th>
                        <th>TGL DIBUAT</th>
                    </tr>
                </thead>
                <tbody>
                    ' . $rows . '
                </tbody>
            </table>
            
            <div class="footer">
                <p>Total Surat: ' . $surat->count() . ' dokumen</p>
                <p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>
            </div>
        </body>
        </html>';
        
        return $html;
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