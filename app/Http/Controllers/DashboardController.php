<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Klasifikasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalSurat = Surat::count();
        $suratTahunIni = Surat::whereYear('tanggal_surat', date('Y'))->count();
        $suratBulanIni = Surat::whereMonth('tanggal_surat', date('m'))
            ->whereYear('tanggal_surat', date('Y'))
            ->count();

        // Data untuk chart per klasifikasi
        $chartKlasifikasiData = [];
        $klasifikasis = Klasifikasi::withCount('surat')->get();

        foreach ($klasifikasis as $k) {
            $chartKlasifikasiData[] = [
                'nama' => $k->nama,
                'jumlah' => $k->surat_count
            ];
        }

        // Data untuk chart per bulan
        $chartBulananData = [];
        for ($i = 1; $i <= 12; $i++) {
            $count = Surat::whereMonth('tanggal_surat', $i)
                ->whereYear('tanggal_surat', date('Y'))
                ->count();

            $chartBulananData[] = [
                'bulan' => date('M', mktime(0, 0, 0, $i, 1)),
                'jumlah' => $count
            ];
        }

        // Surat terbaru
        $suratTerbaru = Surat::with('klasifikasi')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalSurat',
            'suratTahunIni',
            'suratBulanIni',
            'chartKlasifikasiData',
            'chartBulananData',
            'suratTerbaru',
            'klasifikasis'
        ));
    }
}
