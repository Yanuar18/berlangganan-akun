<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-12 col-sm-6 col-md-4">
          <h4 class="card-title">Data Ulasan Pengguna</h4>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2 w-100">
          <form>
            <input id="search-input" class="form-control" type="search" placeholder="Cari Username" aria-label="Search">
          </form>
        </div>
      </div>

      <div class="table-responsive text-center">
        <table class="table table-striped text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Rating</th>
              <th>Ulasan</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($ulasan)): ?>
              <?php $no = 1; foreach ($ulasan as $u): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="nama"><?= esc($u['username'] ?? 'User tidak ditemukan') ?></td>
                <td><?= esc($u['rating']) ?>/5</tdclass=>
                <td><?= esc($u['ulasan']) ?></tdclass=>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td>
                  <form action="<?= base_url('ulasan/delete/'.$u['id']) ?>" method="POST" class="d-inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm text-white" onclick="confirmDelete(this)">
                      <i class="mdi mdi-delete-forever"></i>
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6">Belum ada ulasan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
.modal-dialog { margin: auto; top: -13%; transform: translateY(-50%); }
.swal-popup-tall { height: 400px !important; display: flex; flex-direction: column; justify-content: center; }
</style>

<script>
// Filter pencarian
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase().trim();
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const nama = row.querySelector('.nama')?.textContent.toLowerCase() || '';
    const rating = row.querySelector('.rating')?.textContent.toLowerCase() || '';
    const ulasan = row.querySelector('.ulasan')?.textContent.toLowerCase() || '';
    
    row.style.display = (nama.includes(searchValue) || rating.includes(searchValue) || ulasan.includes(searchValue))
      ? '' : 'none';
  });
});

// SweetAlert konfirmasi hapus
function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data ulasan ini akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal',
    customClass: { popup: 'swal-popup-tall' }
  }).then((result) => {
    if (result.isConfirmed) {
      button.closest('form').submit();
    }
  });
}
</script>

<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: '<?= session()->getFlashdata('success') ?>',
  showConfirmButton: false,
  timer: 3000,
  toast: true,
  position: 'top-end'
});
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: '<?= session()->getFlashdata('error') ?>',
  showConfirmButton: false,
  timer: 3000,
  toast: true,
  position: 'top-end'
});
</script>
<?php endif; ?>

<?= $this->endSection() ?>
