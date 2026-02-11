@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="fas fa-envelope me-2"></i>Daftar Surat Keluar</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('surat.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Surat
            </a>
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('export.excel') }}?{{ http_build_query(request()->except('page')) }}">
                            <i class="fas fa-file-excel me-2"></i>Excel
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('export.pdf') }}?{{ http_build_query(request()->except('page')) }}">
                            <i class="fas fa-file-pdf me-2"></i>PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('export.csv') }}?{{ http_build_query(request()->except('page')) }}">
                            <i class="fas fa-file-csv me-2"></i>CSV
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari perihal/kepada/nomor..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="klasifikasi" class="form-control">
                        <option value="">Semua Klasifikasi</option>
                        @foreach($klasifikasis as $k)
                        <option value="{{ $k->id }}" {{ request('klasifikasi') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} ({{ $k->kode }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="tahun" class="form-control" 
                           placeholder="Tahun" value="{{ request('tahun') }}" min="2000" max="2099">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('surat.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">#</th>
                            <th>No. Surat</th>
                            <th>Tanggal</th>
                            <th>Perihal</th>
                            <th>Kepada</th>
                            <th>Klasifikasi</th>
                            <th>Dibuat Oleh</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($surat as $index => $s)
                        <tr>
                            <td>{{ ($surat->currentPage() - 1) * $surat->perPage() + $index + 1 }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $s->nomor_surat }}</span>
                            </td>
                            <td>{{ $s->tanggal_surat->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->perihal, 40) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->kepada, 30) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $s->klasifikasi->nama }}</span>
                            </td>
                            <td>
                                <small>{{ $s->created_by }}</small>
                                <br>
                                <small class="text-muted">{{ $s->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <!-- Tombol Detail -->
                                <button type="button" class="btn btn-sm btn-info" 
                                        onclick="detailSurat({{ $s->id }}, '{{ $s->nomor_surat }}', '{{ $s->tanggal_surat->format('d/m/Y') }}', '{{ $s->perihal }}', '{{ $s->kepada }}', '{{ $s->klasifikasi->nama }}', '{{ $s->klasifikasi->kode }}', '{{ $s->klasifikasi->prefix ?? '' }}', '{{ $s->counter }}', '{{ $s->tahun }}', '{{ $s->created_by }}', '{{ $s->created_at->format('d/m/Y H:i') }}', '{{ $s->isi_ringkas ?? '' }}')"
                                        title="Lihat detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Tombol Edit - Popup -->
                                <button type="button" class="btn btn-sm btn-warning" 
                                        onclick="editSurat({{ $s->id }})"
                                        title="Edit Surat">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="hapusSurat({{ $s->id }})" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data surat</h5>
                                <a href="{{ route('surat.create') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Buat Surat Baru
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($surat->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <p class="mb-0">Menampilkan {{ $surat->firstItem() }} - {{ $surat->lastItem() }} dari {{ $surat->total() }} surat</p>
                </div>
                <div>
                    {{ $surat->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL DETAIL SURAT -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-alt me-2"></i> Detail Surat Keluar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <h6 class="fw-bold">NOMOR SURAT</h6>
                    <h3 id="txtNomorSurat" class="mb-0"></h3>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr><th width="40%">Tanggal Surat</th><td id="txtTanggalSurat"></td></tr>
                            <tr><th>Klasifikasi</th><td id="txtKlasifikasi"></td></tr>
                            <tr><th>Kode</th><td id="txtKodeKlasifikasi"></td></tr>
                            <tr><th>Prefix</th><td id="txtPrefix"></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr><th width="40%">Counter</th><td id="txtCounter"></td></tr>
                            <tr><th>Tahun</th><td id="txtTahun"></td></tr>
                            <tr><th>Dibuat Oleh</th><td id="txtDibuatOleh"></td></tr>
                            <tr><th>Tanggal Buat</th><td id="txtTanggalBuat"></td></tr>
                        </table>
                    </div>
                </div>
                
                <div class="card mt-2">
                    <div class="card-header bg-light">
                        <i class="fas fa-info-circle me-1"></i> Perihal
                    </div>
                    <div class="card-body">
                        <h5 id="txtPerihal" class="mb-0"></h5>
                    </div>
                </div>
                
                <div class="card mt-2">
                    <div class="card-header bg-light">
                        <i class="fas fa-user me-1"></i> Kepada
                    </div>
                    <div class="card-body">
                        <p id="txtKepada" class="mb-0"></p>
                    </div>
                </div>
                
                <div class="card mt-2">
                    <div class="card-header bg-light">
                        <i class="fas fa-align-left me-1"></i> Isi Ringkas
                    </div>
                    <div class="card-body">
                        <p id="txtIsiRingkas" class="mb-0 text-muted"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <a href="#" id="btnEdit" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus surat ini?</p>
                <p class="text-danger fw-bold">Data yang dihapus tidak dapat dikembalikan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- INCLUDE MODAL EDIT -->
@include('surat.edit-modal')

@endsection

@push('scripts')
<script>
// FUNGSI DETAIL SURAT
function detailSurat(id, nomor, tgl, perihal, kepada, klasifikasi, kode, prefix, counter, tahun, dibuat, tglBuat, isi) {
    console.log('Menampilkan detail surat:', id);
    
    // Isi data ke modal
    document.getElementById('txtNomorSurat').innerText = nomor || '-';
    document.getElementById('txtTanggalSurat').innerText = tgl || '-';
    document.getElementById('txtKlasifikasi').innerHTML = '<span class="badge bg-info">' + (klasifikasi || '-') + '</span>';
    document.getElementById('txtKodeKlasifikasi').innerText = kode || '-';
    document.getElementById('txtPrefix').innerText = prefix || '-';
    document.getElementById('txtCounter').innerText = counter || '-';
    document.getElementById('txtTahun').innerText = tahun || '-';
    document.getElementById('txtDibuatOleh').innerText = dibuat || '-';
    document.getElementById('txtTanggalBuat').innerText = tglBuat || '-';
    document.getElementById('txtPerihal').innerText = perihal || '-';
    document.getElementById('txtKepada').innerText = kepada || '-';
    document.getElementById('txtIsiRingkas').innerText = isi || '-';
    
    // Set link edit
    document.getElementById('btnEdit').href = '/surat/' + id + '/edit';
    
    // Tampilkan modal
    var modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();
}

// FUNGSI HAPUS SURAT
function hapusSurat(id) {
    document.getElementById('formHapus').action = '/surat/' + id;
    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

// CEK SAAT HALAMAN DIMUAT
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Halaman siap, modal detail:', document.getElementById('modalDetail') ? 'ADA' : 'TIDAK ADA');
    console.log('✅ Modal edit:', document.getElementById('modalEdit') ? 'ADA' : 'TIDAK ADA');
    console.log('✅ Modal hapus:', document.getElementById('modalHapus') ? 'ADA' : 'TIDAK ADA');
});
</script>
@endpush