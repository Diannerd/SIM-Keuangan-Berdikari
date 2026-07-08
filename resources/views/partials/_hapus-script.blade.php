<script>
    const hapusModal = document.getElementById('hapusModal');
    hapusModal.addEventListener('show.bs.modal', function (e) {
        const btn   = e.relatedTarget;
        const nama  = btn.getAttribute('data-nama');
        const count = parseInt(btn.getAttribute('data-count') || '0');
        const entitas = '{{ $entitas ?? "data" }}';

        document.getElementById('hapusForm').action = btn.getAttribute('data-action');
        const body = document.getElementById('hapusBody');
        const hapusBtn = document.getElementById('hapusBtn');

        if (count > 0) {
            body.innerHTML = `<b>${nama}</b> masih memiliki <b>${count} data terkait</b>.<br>${entitas} ini tidak dapat dihapus sebelum data terkait dipindahkan.`;
            hapusBtn.style.display = 'none';
        } else {
            body.innerHTML = `Yakin ingin menghapus ${entitas} <b>${nama}</b>? Tindakan ini tidak dapat dibatalkan.`;
            hapusBtn.style.display = 'inline-block';
        }
    });
</script>
