<?php

namespace App\Services;

use App\Models\Surat;
use App\Models\Klasifikasi;
use Carbon\Carbon;

class PenomoranService
{
    /**
     * Generate nomor surat otomatis dengan counter GLOBAL
     * Format: [Prefix]/[Counter]/[Kode]/[Bulan-Romawi]/[Tahun]
     */
    public function generateNomor($klasifikasiId, $tanggal)
    {
        $klasifikasi = Klasifikasi::findOrFail($klasifikasiId);
        $tahun = Carbon::parse($tanggal)->format('Y');
        $bulan = (int) Carbon::parse($tanggal)->format('m');

        // Konversi bulan ke romawi
        $bulanRomawi = $this->convertToRoman($bulan);

        // Ambil counter terakhir secara GLOBAL (dari semua surat)
        $lastSurat = Surat::orderBy('id', 'desc')->first();

        if ($lastSurat) {
            $lastNomor = $lastSurat->nomor_surat;
            $parts = explode('/', $lastNomor);
            $lastCounter = intval($parts[1] ?? 0);
            $newCounter = $lastCounter + 1;
        } else {
            $newCounter = 1;
        }

        return sprintf(
            "%s/%03d/%s/%s/%s",
            $klasifikasi->prefix,
            $newCounter,
            $klasifikasi->kode,
            $bulanRomawi,
            $tahun
        );
    }

    /**
     * Get counter berikutnya secara GLOBAL
     */
    public function getNextCounter()
    {
        $lastSurat = Surat::orderBy('id', 'desc')->first();

        if ($lastSurat) {
            $lastNomor = $lastSurat->nomor_surat;
            $parts = explode('/', $lastNomor);
            return intval($parts[1] ?? 0) + 1;
        }

        return 1;
    }

    /**
     * Get counter terakhir
     */
    public function getLastCounter()
    {
        $lastSurat = Surat::orderBy('id', 'desc')->first();

        if ($lastSurat) {
            $lastNomor = $lastSurat->nomor_surat;
            $parts = explode('/', $lastNomor);
            return intval($parts[1] ?? 0);
        }

        return 0;
    }

    /**
     * Konversi angka ke romawi - PUBLIC
     */
    public function convertToRoman($number)
    {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];

        return $map[$number] ?? $number;
    }

    /**
     * Parse nomor surat menjadi komponen
     */
    public function parseNomorSurat($nomorSurat)
    {
        $parts = explode('/', $nomorSurat);

        return [
            'prefix' => $parts[0] ?? '',
            'counter' => intval($parts[1] ?? 0),
            'kode' => $parts[2] ?? '',
            'bulan_romawi' => $parts[3] ?? '',
            'tahun' => $parts[4] ?? '',
        ];
    }
}
