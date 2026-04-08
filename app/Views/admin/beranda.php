<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
  <div class="row">
    <!-- Total Pendapatan -->
    <div class="col-md-3 stretch-card transparent">
      <div class="card card-tale">
        <div class="card-body">
          <p class="mb-4">Total Pendapatan</p>
          <p class="fs-30 mb-2"><?= number_format($totalPendapatan, 0, ',', '.') ?></p>
        </div>
      </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-md-3 stretch-card transparent">
      <div class="card card-dark-blue">
        <div class="card-body">
          <p class="mb-4">Total Transaksi</p>
          <p class="fs-30 mb-2"><?= esc($totalTransaksi) ?></p>
        </div>
      </div>
    </div>

    <!-- Total Pelanggan -->
    <div class="col-md-3 stretch-card transparent">
      <div class="card card-light-blue">
        <div class="card-body">
          <p class="mb-4">Total Pelanggan</p>
          <p class="fs-30 mb-2"><?= esc($totalUser) ?></p>
        </div>
      </div>
    </div>

    <!-- Total Akun -->
    <div class="col-md-3 stretch-card transparent">
      <div class="card card-light-danger">
        <div class="card-body">
          <p class="mb-4">Total Akun</p>
          <p class="fs-30 mb-2"><?= esc($totalAkun) ?></p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Transaksi Hari Ini</h4>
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
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($transaksi)): ?>
              <?php foreach ($transaksi as $t): ?>
                <tr>
                  <td><?= esc($t['id']) ?></td>
                  <td><?= esc($t['username']) ?></td>
                  <td><?= esc($t['nama_kategori']) ?> - <?= esc($t['tipe_akun']) ?> - <?= esc($t['durasi']) ?></td>
                  <td>Rp <?= number_format($t['harga_bayar'], 0, ',', '.') ?></td>
                  <td><?= date('d M Y', strtotime($t['tgl_pembayaran'])) ?></td>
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
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-muted fst-italic">Belum ada transaksi.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="text-end mt-3 d-flex justify-content-center">
        <a href="<?= base_url('transaksi') ?>" class="btn btn-primary text-light">
          <i class="bi bi-arrow-right-circle"></i> Lihat Semua Transaksi
        </a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>
