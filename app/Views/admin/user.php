<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-12 col-sm-6 col-md-4">
          <h4 class="card-title">Data User</h4>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2 w-100">
            <form>
                <input id="search-input" class="form-control" type="search" placeholder="Cari Username / Email" aria-label="Search">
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
              <th>Username</th>
              <th>Email</th>
              <th>No HP</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($users)): ?>
              <?php $no = 1; foreach ($users as $u): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="username"><?= esc($u['username']) ?></td>
                <td class="email"><?= esc($u['email']) ?></td>
                <td><?= esc($u['no_hp']) ?></td>
                <td><?= esc($u['role']) ?></td>
                <td>
                  <a href="#" class="btn btn-warning btn-sm text-white" title="Edit" data-toggle="modal" data-target="#modalEdit<?= $u['id'] ?>">
                    <i class="mdi mdi-pencil"></i>
                  </a>
                  <form action="<?= base_url('data_user/delete/'.$u['id']) ?>" method="POST" class="d-inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm text-white" title="Hapus" onclick="confirmDelete(this)">
                      <i class="mdi mdi-delete-forever"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="modalEdit<?= $u['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-md">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title">Edit User</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form method="post" action="<?= base_url('data_user/update/'.$u['id']) ?>">
                      <?= csrf_field() ?>
                      <div class="modal-body text-left">
                        <div class="form-group">
                          <label>Username</label>
                          <input type="text" name="username" value="<?= esc($u['username']) ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label>Email</label>
                          <input type="email" name="email" value="<?= esc($u['email']) ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label>No HP</label>
                          <input type="tel" name="no_hp" value="<?= esc($u['no_hp']) ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label>Password <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                          <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group">
                          <label>Role</label>
                          <select name="role" class="form-control" required>
                            <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="pelanggan" <?= $u['role'] == 'pelanggan' ? 'selected' : '' ?>>Pelanggan</option>
                          </select>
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
              <tr><td colspan="6">Belum ada data user.</td></tr>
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
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form method="post" action="<?= base_url('data_user/store') ?>">
        <?= csrf_field() ?>
        <div class="modal-body text-left">
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>No HP</label>
            <input type="tel" name="no_hp" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
              <option value="" hidden selected>Pilih Role</option>
              <option value="admin">Admin</option>
              <option value="pelanggan">Pelanggan</option>
            </select>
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
    const username = row.querySelector('.username')?.textContent.toLowerCase() || '';
    const email = row.querySelector('.email')?.textContent.toLowerCase() || '';
    
    // tampilkan hanya kalau cocok
    row.style.display = (username.includes(searchValue) || email.includes(searchValue)) 
      ? '' 
      : 'none';
  });
});
</script>


<script>
function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data user ini akan dihapus!",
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
  timer: 2500,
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
  timer: 2500,
  toast: true,
  position: 'top-end'
});
</script>
<?php endif; ?>

<?= $this->endSection() ?>
