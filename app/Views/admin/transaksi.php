<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">


<div class="container my-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Transaksi</h4>
        <input id="search-input" class="form-control w-25" type="search" placeholder="Cari ID / Customer / Akun">
      </div>

      <div class="table-responsive">
        <table class="table table-striped text-center align-middle">
          <thead class="table-light">
            <tr>
              <th>ID Transaksi</th>
              <th>Customer</th>
              <th>Akun</th>
              <th>Harga</th>
              <th>Tgl Bayar</th>
              <th>Bukti</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
  <?php $no = 1; foreach ($transaksi as $t): ?>
    <tr>
      <td class="id"><?= esc($t['id']) ?></td>
      <td class="nama"><?= esc($t['username']) ?></td>
      <td><?= esc($t['nama_kategori']) ?> - <?= esc($t['tipe_akun']) ?> - <?= esc($t['durasi']) ?></td>
      <td>Rp <?= number_format($t['harga_bayar'], 0, ',', '.') ?></td>
      <td><?= date('d M Y', strtotime($t['tgl_pembayaran'])) ?></td>
      <td>
        <!-- Tombol buka modal bukti -->
        <button type="button" class="btn btn-sm btn-outline-primary"
                data-toggle="modal" data-target="#buktiModal<?= $t['id'] ?>">
          Lihat
        </button>
      </td>
      <td>
        <?php if ($t['status_proses'] === 'diproses'): ?>
          <span class="badge bg-success text-light">Diproses</span>
        <?php elseif ($t['status_proses'] === 'disetujui'): ?>
          <span class="badge bg-info text-light">Disetujui</span>
        <?php elseif ($t['status_proses'] === 'selesai'): ?>
          <span class="badge bg-dark text-light">Selesai</span>
        <?php else: ?>
          <span class="badge bg-danger text-light">Ditolak</span>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($t['status_proses'] === 'disetujui' && $t['detail_akun_id']): ?>
            <a href="#" class="btn btn-info btn-sm text-white" data-toggle="modal" data-target="#modalDetail<?= $t['id'] ?>">
                <i class="mdi mdi-eye"></i>
            </a>
        <?php elseif (!$t['detail_akun_id'] && $t['status_proses'] !== 'selesai' && $t['status_proses'] !== 'ditolak'): ?>
            <a href="#" class="btn btn-success btn-sm text-white" data-toggle="modal" data-target="#modalEdit<?= $t['id'] ?>">
                <i class="mdi mdi-plus"></i>
            </a>
        <?php elseif ($t['status_proses'] === 'ditolak'): ?>
            <span class="text-danger fw-bold">Sudah Ditolak</span>
        <?php elseif ($t['status_proses'] === 'selesai'): ?>
            <span class="text-success fw-bold">Sudah Selesai</span>
        <?php else: ?>
            <span class="text-muted">Tidak Tersedia</span>
        <?php endif; ?>
      </td>
    </tr>

    <!-- Modal + -->
<div class="modal fade" id="modalEdit<?= $t['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Akun Pembelian</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <form method="post" action="<?= base_url('transaksi/updateAkun/' . $t['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body text-left">

          <div class="form-group">
            <label class="mt-2">Inputkan Akun</label>
            <small class="text-muted d-block mb-1"> Abaikan jika ditolak <span class="text-danger"> * </span></small>
            <select name="detail_akun_id" class="form-control" required>
              <option value="" hidden selected> Pilih Akun </option>
              <?php foreach ($detail_akun as $da): ?>
                <?php if ($da['akun_id'] == $t['akun_id']): ?>
                  <option value="<?= $da['id'] ?>">
                    <?= esc($da['email_akun']) ?> - <?= esc($da['password_akun']) ?>
                  </option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status_proses" class="form-control" required>
              <option value="" hidden selected>Perbarui Status</option>
              <option value="disetujui">Disetujui</option>
              <option value="ditolak">Ditolak</option>
            </select>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success text-white">Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail<?= $t['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Data Akun Pembelian</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <form method="post" action="<?= base_url('transaksi/updateStatus/' . $t['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body text-left">

          <div class="form-group">
            <label>Email Akun</label>
            <input type="email" name="email_akun" 
                   value="<?= esc($t['email_akun'] ?? '-') ?>" 
                   class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Password Akun</label>
            <input type="text" name="password_akun" 
                   value="<?= esc($t['password_akun'] ?? '-') ?>" 
                   class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status_proses" class="form-control" required>
              <option value="" hidden selected>Perbarui Status</option>
              <option value="disetujui" <?= $t['status_proses'] == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
              <option value="selesai" <?= $t['status_proses'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-info text-white">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>


    <!-- Modal Bukti Pembayaran -->
    <div class="modal fade" id="buktiModal<?= $t['id'] ?>" tabindex="-1" aria-labelledby="buktiModalLabel<?= $t['id'] ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="buktiModalLabel<?= $t['id'] ?>">Bukti Pembayaran</h5>
          </div>
          <div class="modal-body text-center">
            <img src="<?= base_url('assets/bukti_pembayaran/' . $t['bukti_pembayaran']) ?>" 
                 alt="Bukti Pembayaran" class="img-fluid rounded">
          </div>
          <div class="modal-footer d-flex justify-content-between">
            <a href="<?= base_url('assets/bukti_pembayaran/' . $t['bukti_pembayaran']) ?>" 
               download class="btn btn-primary text-light">
              <i class="bi bi-download"></i> Download
            </a>
            <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>

  <?php endforeach; ?>
</tbody>

        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const val = this.value.toLowerCase().trim();
  document.querySelectorAll('tbody tr').forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(val) ? '' : 'none';
  });
});
</script>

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

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data Transaksi ini akan dihapus!",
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
