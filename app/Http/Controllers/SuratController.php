<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Klasifikasi;
use App\Services\PenomoranService;
use App\Services\ExportService;
use App\Exports\SuratExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    protected $penomoranService;
    protected $exportService;

    public function __construct(PenomoranService $penomoranService, ExportService $exportService)
    {
        $this->penomoranService = $penomoranService;
        $this->exportService = $exportService;
    }

    public function index(Request $request)
    {
        $query = Surat::with('klasifikasi')->latest();

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('perihal', 'like', '%' . $request->search . '%')
                    ->orWhere('kepada', 'like', '%' . $request->search . '%')
                    ->orWhere('nomor_surat', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('klasifikasi') && $request->klasifikasi) {
            $query->where('klasifikasi_id', $request->klasifikasi);
        }

        if ($request->has('tahun') && $request->tahun) {
            $query->where('tahun', $request->tahun);
        }

        $surat = $query->paginate(10)->withQueryString();
        $klasifikasis = Klasifikasi::all();

        return view('surat.index', compact('surat', 'klasifikasis'));
    }

    public function create()
    {
        $klasifikasis = Klasifikasi::all();
        $nextCounter = $this->penomoranService->getNextCounter();

        return view('surat.create', compact('klasifikasis', 'nextCounter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'klasifikasi_id' => 'required|exists:klasifikasis,id',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'kepada' => 'required|string|max:255',
            'isi_ringkas' => 'nullable|string',
        ]);

        // Generate nomor surat dengan counter GLOBAL
        $nomorSurat = $this->penomoranService->generateNomor(
            $request->klasifikasi_id,
            $request->tanggal_surat
        );

        // Parse counter dari nomor surat
        preg_match('/\/(\d{3})\//', $nomorSurat, $matches);
        $counter = intval($matches[1]);

        Surat::create([
            'nomor_surat' => $nomorSurat,
            'klasifikasi_id' => $request->klasifikasi_id,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'kepada' => $request->kepada,
            'isi_ringkas' => $request->isi_ringkas,
            'tahun' => date('Y', strtotime($request->tanggal_surat)),
            'counter' => $counter,
            'created_by' => auth()->user()->name,
        ]);

        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil ditambahkan. Nomor: ' . $nomorSurat);
    }

    /**
     * Display the specified resource.
     * Mengembalikan JSON untuk popup modal
     */
    public function show(Surat $surat)
    {
        try {
            // Load relasi klasifikasi
            $surat->load('klasifikasi');

            // Format data untuk response
            $data = [
                'id' => $surat->id,
                'nomor_surat' => $surat->nomor_surat,
                'klasifikasi_id' => $surat->klasifikasi_id,
                'tanggal_surat' => $surat->tanggal_surat ? $surat->tanggal_surat->format('d/m/Y') : '-',
                'tanggal_surat_original' => $surat->tanggal_surat ? $surat->tanggal_surat->format('Y-m-d') : '', // UNTUK INPUT DATE
                'perihal' => $surat->perihal ?? '-',
                'kepada' => $surat->kepada ?? '-',
                'isi_ringkas' => $surat->isi_ringkas ?? '-',
                'tahun' => $surat->tahun ?? '-',
                'counter' => $surat->counter ?? '-',
                'created_by' => $surat->created_by ?? '-',
                'created_at' => $surat->created_at ? $surat->created_at->format('d/m/Y H:i') : '-',
                'updated_at' => $surat->updated_at ? $surat->updated_at->format('d/m/Y H:i') : '-',
                'klasifikasi' => $surat->klasifikasi ? [
                    'id' => $surat->klasifikasi->id,
                    'nama' => $surat->klasifikasi->nama ?? '-',
                    'kode' => $surat->klasifikasi->kode ?? '-',
                    'prefix' => $surat->klasifikasi->prefix ?? '-',
                ] : null
            ];

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }


    public function edit(Surat $surat)
    {
        $klasifikasis = Klasifikasi::all();
        return view('surat.edit', compact('surat', 'klasifikasis'));
    }

    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'klasifikasi_id' => 'required|exists:klasifikasis,id',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'kepada' => 'required|string|max:255',
            'isi_ringkas' => 'nullable|string',
        ]);

        $surat->update([
            'klasifikasi_id' => $request->klasifikasi_id,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'kepada' => $request->kepada,
            'isi_ringkas' => $request->isi_ringkas,
            'tahun' => date('Y', strtotime($request->tanggal_surat)),
        ]);

        // Jika request AJAX, return JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Surat berhasil diperbarui',
                'data' => $surat->load('klasifikasi')
            ]);
        }

        // Jika request biasa, redirect
        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil diperbarui');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil dihapus');
    }

    /**
     * Export data surat ke berbagai format
     */
    public function export($format = null)
    {
        // Ambil format dari route parameter
        $format = $format ?? request('format');

        // Validasi format
        $allowedFormats = ['excel', 'pdf', 'csv'];
        if (!in_array($format, $allowedFormats)) {
            return redirect()->back()->with('error', 'Format export tidak valid!');
        }

        // Ambil parameter filter dari request
        $filters = [
            'search' => request('search'),
            'klasifikasi_id' => request('klasifikasi'),
            'tahun' => request('tahun'),
        ];

        try {
            switch ($format) {
                case 'excel':
                    return $this->exportService->exportToExcel($filters);
                case 'pdf':
                    return $this->exportService->exportToPDF($filters);
                case 'csv':
                    return $this->exportService->exportToCSV($filters);
                default:
                    return redirect()->back()->with('error', 'Format tidak didukung');
            }
        } catch (\Exception $e) {
            \Log::error('Export error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function getCounter(Request $request)
    {
        $counter = $this->penomoranService->getNextCounter();
        return response()->json(['counter' => $counter]);
    }

    // HANYA UNTUK MIGRASI DATA - HAPUS SETELAH DIGUNAKAN
    public function regenerateAllNumbers()
    {
        if (app()->environment('production')) {
            return redirect()->back()->with('error', 'Fitur ini hanya untuk development');
        }

        $surats = Surat::with('klasifikasi')
            ->orderBy('tanggal_surat')
            ->orderBy('created_at')
            ->get();

        $counter = 1;
        $updated = 0;

        foreach ($surats as $surat) {
            $klasifikasi = $surat->klasifikasi;

            if (!$klasifikasi) {
                continue;
            }

            $tanggal = $surat->tanggal_surat;
            $bulan = (int) date('m', strtotime($tanggal));
            $tahun = date('Y', strtotime($tanggal));
            $bulanRomawi = $this->penomoranService->convertToRoman($bulan);

            $nomorBaru = sprintf(
                "%s/%03d/%s/%s/%s",
                $klasifikasi->prefix,
                $counter,
                $klasifikasi->kode,
                $bulanRomawi,
                $tahun
            );

            $surat->update([
                'nomor_surat' => $nomorBaru,
                'counter' => $counter,
                'tahun' => $tahun
            ]);

            $counter++;
            $updated++;
        }

        return "✅ Berhasil regenerate {$updated} nomor surat. Counter terakhir: " . ($counter - 1);
    }

    public function backup()
    {
        $databasePath = database_path('database.sqlite');
        $backupPath = storage_path('app/backups/database-' . date('Y-m-d-His') . '.sqlite');

        if (!is_dir(dirname($backupPath))) {
            mkdir(dirname($backupPath), 0755, true);
        }

        if (copy($databasePath, $backupPath)) {
            return response()->download($backupPath)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Gagal membuat backup');
    }
}
