<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-12 col-sm-6 col-md-4">
          <h4 class="card-title">Data Akun</h4>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2 w-100">
          <form>
            <input id="search-input" class="form-control" type="search" placeholder="Cari Email / Tipe Akun" aria-label="Search">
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
              <th>Kategori</th>
              <th>Tipe</th>
              <th>Durasi</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($akun)): ?>
              <?php $no = 1; foreach ($akun as $a): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="kategori"><?= esc($a['nama_kategori']) ?></td>
                <td class="tipe"><?= esc($a['tipe_akun']) ?></td>
                <td><?= esc($a['durasi']) ?></td>
                <td>Rp <?= number_format($a['harga'], 0, ',', '.') ?></td>
                <td>
                    <?= ($a['stok'] > 0) 
                        ? esc($a['stok']) 
                        : '<span class="text-muted fst-italic">Tambahkan akun di menu Detail Akun</span>' ?>
                </td>
                <td>
                    <a href="#" class="btn btn-warning btn-sm text-white" data-toggle="modal" data-target="#modalEdit<?= $a['id'] ?>">
                        <i class="mdi mdi-pencil"></i>
                    </a>
                    <form action="<?= base_url('akun/delete/'.$a['id']) ?>" method="POST" class="d-inline-block">
                        <?= csrf_field() ?>
                        <button type="button" class="btn btn-danger btn-sm text-white" onclick="confirmDelete(this)">
                        <i class="mdi mdi-delete-forever"></i>
                        </button>
                    </form>
                </td>
              </tr>

              <!-- Modal Edit -->
<div class="modal fade" id="modalEdit<?= $a['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title">Edit Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <form method="post" action="<?= base_url('akun/update/'.$a['id']) ?>">
        <?= csrf_field() ?>

        <div class="modal-body text-left">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Kategori</label>
              <select name="kategori_id" class="form-control" required>
                <?php foreach ($kategori as $k): ?>
                  <option value="<?= $k['id'] ?>" <?= $a['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                    <?= $k['nama_kategori'] ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label>Tipe Akun</label>
              <select name="tipe_akun" class="form-control" required>
                <option value="Private" <?= $a['tipe_akun'] == 'Private' ? 'selected' : '' ?>>Private</option>
                <option value="Sharing" <?= $a['tipe_akun'] == 'Sharing' ? 'selected' : '' ?>>Sharing</option>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label>Durasi</label>
              <input type="text" name="durasi" value="<?= esc($a['durasi']) ?>" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Harga</label>
              <input type="number" name="harga" value="<?= esc($a['harga']) ?>" class="form-control" required>
            </div>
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
              <tr><td colspan="8">Belum ada data akun.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <form method="post" action="<?= base_url('akun/store') ?>">
        <?= csrf_field() ?>

        <div class="modal-body text-left">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Kategori</label>
              <select name="kategori_id" class="form-control" required>
                <option value="" hidden selected>Pilih Kategori</option>
                <?php foreach ($kategori as $k): ?>
                  <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label>Tipe Akun</label>
              <select name="tipe_akun" class="form-control" required>
                <option value="Private">Private</option>
                <option value="Sharing">Sharing</option>
              </select>
            </div>

            <div class="form-group col-md-6">
              <label>Durasi</label>
              <input type="text" name="durasi" class="form-control" placeholder="contoh: 1 bulan" required>
            </div>
            <div class="form-group col-md-6">
              <label>Harga</label>
              <input type="number" name="harga" class="form-control" required>
            </div>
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


<!-- Style & Script SweetAlert -->
<style>
.modal-dialog { margin: auto; top: -13%; transform: translateY(-50%); }
.swal-popup-tall { height: 400px !important; display: flex; flex-direction: column; justify-content: center; }
</style>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase().trim();
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const username = row.querySelector('.kategori')?.textContent.toLowerCase() || '';
    const email = row.querySelector('.tipe')?.textContent.toLowerCase() || '';
    
    // tampilkan hanya kalau cocok
    row.style.display = (username.includes(searchValue) || email.includes(searchValue)) 
      ? '' 
      : 'none';
  });
});

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data akun ini akan dihapus!",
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
