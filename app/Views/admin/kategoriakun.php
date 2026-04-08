<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-12 col-sm-6 col-md-4">
          <h4 class="card-title">Data Kategori Akun</h4>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2 w-100">
          <form>
            <input id="search-input" class="form-control" type="search" placeholder="Cari Nama Kategori" aria-label="Search">
          </form>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2">
          <button type="button" class="btn btn-primary btn-sm w-100" data-toggle="modal" data-target="#modalTambah">
            <i class="mdi mdi-plus-circle-outline mr-1"></i> Tambah
          </button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-striped text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama Kategori</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($kategori)): ?>
              <?php $no = 1; foreach ($kategori as $k): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                  <img src="<?= base_url('assets/produk/'.$k['foto']) ?>" alt="foto" width="60" height="60" class="rounded">
                </td>
                <td class="nama_kategori"><?= esc($k['nama_kategori']) ?></td>
                <td>
                  <a href="#" class="btn btn-warning btn-sm text-white" title="Edit" data-toggle="modal" data-target="#modalEdit<?= $k['id'] ?>">
                    <i class="mdi mdi-pencil"></i>
                  </a>
                  <form action="<?= base_url('kategori/delete/'.$k['id']) ?>" method="POST" class="d-inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm text-white" title="Hapus" onclick="confirmDelete(this)">
                      <i class="mdi mdi-delete-forever"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="modalEdit<?= $k['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-md">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title">Edit Kategori</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form method="post" action="<?= base_url('kategori/update/'.$k['id']) ?>" enctype="multipart/form-data">
                      <?= csrf_field() ?>
                      <div class="modal-body text-left">
                        <div class="form-group">
                          <label>Nama Kategori</label>
                          <input type="text" name="nama_kategori" value="<?= esc($k['nama_kategori']) ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label>Foto</label><br>
                          <img src="<?= base_url('assets/produk/'.$k['foto']) ?>" width="70" class="mb-2 rounded">
                          <input type="file" name="foto" class="form-control">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4">Belum ada data kategori akun.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Kategori</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form method="post" action="<?= base_url('kategori/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body text-left">
          <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
      .modal-dialog {
    margin: auto;
    top: -13%;  
    transform: translateY(-50%);
}

.swal-popup-tall {
  height: 400px !important; /* atur sesuai kebutuhan, bisa 800px juga */
  display: flex;
  flex-direction: column;
  justify-content: center;
}
</style>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase().trim();
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const nama = row.querySelector('.nama_kategori')?.textContent.toLowerCase() || '';
    row.style.display = nama.includes(searchValue) ? '' : 'none';
  });
});

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data kategori ini akan dihapus!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal',
    customClass: {
      popup: 'swal-popup-tall',
    }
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
