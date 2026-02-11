<!-- MODAL EDIT SURAT -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalEditLabel">
                    <i class="fas fa-edit me-2"></i> Edit Surat Keluar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="formEditSurat" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body">
                    <!-- Loading Spinner -->
                    <div id="editLoading" class="text-center py-4" style="display: none;">
                        <div class="spinner-border text-warning" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data surat...</p>
                    </div>
                    
                    <!-- Content Edit Form -->
                    <div id="editContent">
                        <!-- Preview Nomor Surat (Readonly) -->
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">Nomor Surat</small>
                                    <h5 id="editNomorSurat" class="mb-0 fw-bold"></h5>
                                </div>
                                <span class="badge bg-info" id="editStatusCounter">Counter: </span>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editKlasifikasi" class="form-label fw-bold">Klasifikasi Surat <span class="text-danger">*</span></label>
                                    <select name="klasifikasi_id" id="editKlasifikasi" class="form-select" required>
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
                                    <label for="editTanggalSurat" class="form-label fw-bold">Tanggal Surat <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_surat" id="editTanggalSurat" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="editPerihal" class="form-label fw-bold">Perihal <span class="text-danger">*</span></label>
                                    <input type="text" name="perihal" id="editPerihal" class="form-control" 
                                           placeholder="Masukkan perihal surat" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editKepada" class="form-label fw-bold">Kepada <span class="text-danger">*</span></label>
                                    <input type="text" name="kepada" id="editKepada" class="form-control" 
                                           placeholder="Nama instansi/penerima" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editIsiRingkas" class="form-label fw-bold">Isi Ringkas</label>
                                    <textarea name="isi_ringkas" id="editIsiRingkas" class="form-control" 
                                              rows="3" placeholder="Ringkasan isi surat (opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden Fields -->
                        <input type="hidden" id="editSuratId">
                        <input type="hidden" name="counter" id="editCounter">
                        <input type="hidden" name="tahun" id="editTahun">
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning" id="btnUpdateSurat">
                        <i class="fas fa-save me-1"></i> Update Surat
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// CEK JQUERY DAN LOAD DATA EDIT
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Modal edit siap');
    
    // Fungsi editSurat didefinisikan secara global
    window.editSurat = function(id) {
        console.log('✏️ Membuka edit surat ID:', id);
        
        // Tampilkan loading
        const loadingEl = document.getElementById('editLoading');
        const contentEl = document.getElementById('editContent');
        
        if (loadingEl) loadingEl.style.display = 'block';
        if (contentEl) contentEl.style.display = 'none';
        
        // Set action form
        const form = document.getElementById('formEditSurat');
        if (form) form.action = '/surat/' + id;
        
        // Fetch data surat
        fetch('/surat/' + id)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                console.log('📦 Data diterima:', data);
                
                // Isi form dengan data
                document.getElementById('editNomorSurat').innerText = data.nomor_surat || '-';
                document.getElementById('editKlasifikasi').value = data.klasifikasi_id || '';
                document.getElementById('editTanggalSurat').value = data.tanggal_surat_original || '';
                document.getElementById('editPerihal').value = data.perihal || '';
                document.getElementById('editKepada').value = data.kepada || '';
                document.getElementById('editIsiRingkas').value = data.isi_ringkas || '';
                document.getElementById('editCounter').value = data.counter || '';
                document.getElementById('editTahun').value = data.tahun || '';
                document.getElementById('editSuratId').value = data.id || '';
                document.getElementById('editStatusCounter').innerText = 'Counter: ' + (data.counter || '-');
                
                // Sembunyikan loading, tampilkan form
                if (loadingEl) loadingEl.style.display = 'none';
                if (contentEl) contentEl.style.display = 'block';
                
                // Tampilkan modal
                const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
                modal.show();
            })
            .catch(error => {
                console.error('❌ Error:', error);
                alert('Gagal memuat data surat: ' + error.message);
                if (loadingEl) loadingEl.style.display = 'none';
            });
    };
    
    // Handle form submit
    const form = document.getElementById('formEditSurat');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const url = form.action;
            
            // Disable submit button
            const btnSubmit = document.getElementById('btnUpdateSurat');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';
            }
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('✅ Update sukses:', data);
                
                // Tampilkan pesan sukses
                alert('Surat berhasil diperbarui!');
                
                // Tutup modal
                bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
                
                // Reload halaman
                location.reload();
            })
            .catch(error => {
                console.error('❌ Error update:', error);
                alert('Gagal memperbarui surat: ' + error.message);
                
                // Enable submit button
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = '<i class="fas fa-save me-1"></i> Update Surat';
                }
            });
        });
    }
    
    // Reset form saat modal ditutup
    const modal = document.getElementById('modalEdit');
    if (modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('formEditSurat');
            if (form) form.reset();
            
            const btnSubmit = document.getElementById('btnUpdateSurat');
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-save me-1"></i> Update Surat';
            }
        });
    }
});
</script>
@endpush