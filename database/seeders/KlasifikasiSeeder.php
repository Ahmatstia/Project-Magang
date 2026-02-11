<?php

namespace Database\Seeders;

use App\Models\Klasifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KlasifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode' => '500.2', 'nama' => 'Perdagangan', 'prefix' => 'PDG'],
            ['kode' => '800', 'nama' => 'Sekretariat', 'prefix' => 'SEK'],
            ['kode' => '500.9', 'nama' => 'Perindustrian', 'prefix' => 'IND'],
            ['kode' => '900', 'nama' => 'Keuangan', 'prefix' => 'KEU'],
            ['kode' => '000.8', 'nama' => 'Perencanaan', 'prefix' => 'REN'],
        ];

        foreach ($data as $item) {
            Klasifikasi::create($item);
        }

        $this->command->info('✅ Data klasifikasi berhasil ditambahkan!');
    }
}