        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Konfirmasi hapus
document.querySelectorAll('.btn-confirm-delete').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        if (!confirm(btn.dataset.confirm || 'Apakah Anda yakin ingin menghapus data ini?')) {
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>
