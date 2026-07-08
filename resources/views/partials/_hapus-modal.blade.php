{{-- Parameter yang harus dikirim: $judul, $entitas --}}
<div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass" style="background:var(--navy-panel);">
            <div class="modal-header border-0">
                <h5 class="modal-title text-light">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                    {{ $judul ?? 'Konfirmasi Hapus' }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-light" id="hapusBody"></div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <form id="hapusForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill" id="hapusBtn">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
