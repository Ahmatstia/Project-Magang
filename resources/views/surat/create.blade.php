@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="fas fa-plus-circle me-2"></i>Buat Surat Baru</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('surat.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('surat.store') }}" method="POST" id="suratForm">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="klasifikasi_id" class="form-label">Klasifikasi Surat *</label>
                            <select name="klasifikasi_id" id="klasifikasi_id" class="form-control" required>
                                <option value="">Pilih Klasifikasi</option>
                                @foreach($klasifikasis as $k)
                                <option value="{{ $k->id }}" data-kode="{{ $k->kode }}" data-prefix="{{ $k->prefix }}">
                                    {{ $k->nama }} ({{ $k->kode }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_surat" class="form-label">Tanggal Surat *</label>
                            <input type="date" name="tanggal_surat" id="tanggal_surat" 
                                   class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fa-2x me-3 mt-1"></i>
                                <div>
                                    <h6 class="alert-heading">Preview Nomor Surat</h6>
                                    <div id="nomorPreview" class="fs-5 fw-bold">
                                        Pilih klasifikasi dan tanggal untuk melihat preview
                                    </div>
                                    <div class="mt-2">
                                        <small>Format: [Prefix]/[Counter]/[Kode]/[Bulan-Romawi]/[Tahun]</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="perihal" class="form-label">Perihal *</label>
                            <input type="text" name="perihal" id="perihal" 
                                   class="form-control" placeholder="Masukkan perihal surat" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kepada" class="form-label">Kepada *</label>
                            <input type="text" name="kepada" id="kepada" 
                                   class="form-control" placeholder="Nama instansi/penerima" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="isi_ringkas" class="form-label">Isi Ringkas</label>
                            <textarea name="isi_ringkas" id="isi_ringkas" class="form-control" 
                                      rows="3" placeholder="Ringkasan isi surat (opsional)"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-end">
                            <button type="reset" class="btn btn-warning me-2">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Surat
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const klasifikasiSelect = document.getElementById('klasifikasi_id');
    const tanggalInput = document.getElementById('tanggal_surat');
    const nomorPreview = document.getElementById('nomorPreview');
    
    async function updatePreview() {
        const klasifikasiId = klasifikasiSelect.value;
        const tanggal = tanggalInput.value;
        
        if (!klasifikasiId || !tanggal) {
            nomorPreview.innerHTML = 'Pilih klasifikasi dan tanggal untuk melihat preview';
            return;
        }
        
        const selectedOption = klasifikasiSelect.options[klasifikasiSelect.selectedIndex];
        const kode = selectedOption.dataset.kode;
        const prefix = selectedOption.dataset.prefix;
        const tahun = new Date(tanggal).getFullYear();
        
        // Ambil counter dari server
        try {
            const response = await fetch('/surat/counter', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            const counter = data.counter.toString().padStart(3, '0');
            
            // Convert bulan ke romawi (sederhana)
            const bulan = new Date(tanggal).getMonth() + 1;
            const roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
            const bulanRomawi = roman[bulan - 1];
            
            const nomor = `${prefix}/${counter}/${kode}/${bulanRomawi}/${tahun}`;
            nomorPreview.innerHTML = `<span class="badge bg-success fs-6">${nomor}</span>`;
        } catch (error) {
            console.error('Error:', error);
            nomorPreview.innerHTML = 'Error loading preview';
        }
    }
    
    klasifikasiSelect.addEventListener('change', updatePreview);
    tanggalInput.addEventListener('change', updatePreview);
    
    // Initialize preview on page load
    document.addEventListener('DOMContentLoaded', updatePreview);
</script>
@endpush
@endsection