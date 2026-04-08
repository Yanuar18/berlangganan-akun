<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="row mb-3 d-flex justify-content-between align-items-center">
        <div class="col-12 col-sm-6 col-md-4">
          <h4 class="card-title">Data Detail Akun</h4>
        </div>
        <div class="col-12 col-sm-6 col-md-3 mb-2 w-100">
          <form>
            <input id="search-input" class="form-control" type="search" placeholder="Cari Data Akun" aria-label="Search">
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
              <th>Data Akun</th>
              <th>Email Akun</th>
              <th>Password Akun</th>
              <th>Slot Tersedia</th>
              <th>Status Akun</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($detail)): ?>
              <?php $no = 1; foreach ($detail as $d): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php
                    $akunData = array_filter($akun, fn($a) => $a['id'] == $d['akun_id']);
                    $akunData = reset($akunData);

                    if ($akunData) {
                        echo esc($akunData['tipe_akun']) . ' - ' . esc($akunData['nama_kategori']) . ' - ' . esc($akunData['durasi']) . '';
                    } else {
                        echo esc($d['tipe_akun'] ?? '—');
                    }
                    ?>
                </td>
                <td class="email"><?= esc($d['email_akun']) ?></td>
                <td><?= esc($d['password_akun']) ?></td>
                <td><?= esc($d['slot_tersedia']) ?></td>
                <td class="status"><?= ucfirst(esc($d['status_akun'])) ?></td>
                <td>
                  <a href="#" class="btn btn-warning btn-sm text-white" data-toggle="modal" data-target="#modalEdit<?= $d['id'] ?>">
                    <i class="mdi mdi-pencil"></i>
                  </a>
                  <form action="<?= base_url('detail-akun/delete/'.$d['id']) ?>" method="POST" class="d-inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm text-white" onclick="confirmDelete(this)">
                      <i class="mdi mdi-delete-forever"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="modalEdit<?= $d['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title">Edit Detail Akun</h5>
                      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form method="post" action="<?= base_url('detail-akun/update/'.$d['id']) ?>">
                      <?= csrf_field() ?>
                      <div class="modal-body text-left">
                        <div class="form-row">
                          <div class="form-group col-md-6">
                            <label>Akun</label>
                            <select name="akun_id" class="form-control" required>
                              <?php foreach ($akun as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= $a['id'] == $d['akun_id'] ? 'selected' : '' ?>>
                                  <?= $a['tipe_akun'] ?> - <?= $a['nama_kategori'] ?> - <?= $a['durasi'] ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="form-group col-md-6">
                            <label>Email Akun</label>
                            <input type="email" name="email_akun" value="<?= esc($d['email_akun']) ?>" class="form-control" required>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-group col-md-4">
                            <label>Password Akun</label>
                            <input type="text" name="password_akun" value="<?= esc($d['password_akun']) ?>" class="form-control" required>
                          </div>
                          <div class="form-group col-md-4">
                            <label>Slot Tersedia</label>
                            <input type="number" name="slot_tersedia" value="<?= esc($d['slot_tersedia']) ?>" class="form-control" required>
                          </div>
                          <div class="form-group col-md-4">
                            <label>Status Akun</label>
                            <select name="status_akun" class="form-control" required>
                              <option value="ada" <?= $d['status_akun'] == 'ada' ? 'selected' : '' ?>>Ada</option>
                              <option value="habis" <?= $d['status_akun'] == 'habis' ? 'selected' : '' ?>>Habis</option>
                            </select>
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
              <tr><td colspan="7">Belum ada data detail akun.</td></tr>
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
        <h5 class="modal-title">Tambah Detail Akun</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form method="post" action="<?= base_url('detail-akun/store') ?>">
        <?= csrf_field() ?>
        <div class="modal-body text-left">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Akun</label>
              <select name="akun_id" class="form-control" required>
                <option hidden selected>Pilih Akun</option>
                <?php foreach ($akun as $a): ?>
                  <option value="<?= $a['id'] ?>"><?= $a['tipe_akun'] ?> - <?= $a['nama_kategori'] ?> - <?= $a['durasi'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label>Email Akun</label>
              <input type="email" name="email_akun" class="form-control" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Password Akun</label>
              <input type="text" name="password_akun" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Slot</label>
              <input type="number" name="slot_tersedia" class="form-control" required>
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

<!-- SweetAlert & Style -->
<style>
.modal-dialog { margin: auto; top: -13%; transform: translateY(-50%); }
.swal-popup-tall { height: 400px !important; display: flex; flex-direction: column; justify-content: center; }
</style>

<script>

document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase().trim();
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const akun = row.cells[1]?.textContent.toLowerCase() || '';
    const email = row.querySelector('.email')?.textContent.toLowerCase() || '';
    const status = row.querySelector('.status')?.textContent.toLowerCase() || '';

    // tampilkan kalau salah satu kolom mengandung keyword
    if (akun.includes(searchValue) || email.includes(searchValue) || status.includes(searchValue)) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});


function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data detail akun ini akan dihapus!",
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
