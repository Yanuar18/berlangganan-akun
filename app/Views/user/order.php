<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Account Namira</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('assets'); ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?= base_url('assets'); ?>/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet">
</head>

<style>
    /* Style untuk menu aktif saat scroll */
.navbar-nav .nav-link {
    position: relative;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link.active {
    background-color: rgba(255, 255, 255, 0.2);
    color: #ffffff !important;
    border-radius: 5px;
}

.navbar-nav .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 5px;
}
</style>

<body>

<!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border" style="width: 3rem; height: 3rem; " role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

        <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar p-0">
        <div class="row gx-0 px-5 align-items-center" style="background-color: #FF3F7F;">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="navbar navbar-light position-relative" style="width: 250px;">
                    <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                        data-bs-toggle="collapse" data-bs-target="#allCat">
                        <h4 class="m-0">Account-Namira</h4>
                    </button>
                </nav>
            </div>
            <div class="col-12 col-lg-9">
                <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #FF3F7F;">
                    <a href="" class="navbar-brand d-block d-lg-none">
                        <h1 class="display-5 text-secondary m-0"><i
                                class="fas fa-shopping-bag text-white me-2"></i>Account</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars fa-1x"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <a href="<?= base_url('/index#beranda'); ?>" class="nav-item nav-link">Beranda</a>
                            <a href="<?= base_url('/index#produk'); ?>" class="nav-item nav-link">Produk</a>
                            <a href="<?= base_url('/index#ulasan'); ?>" class="nav-item nav-link">Ulasan</a>
                            <a href="<?= base_url('/index#kontak'); ?>" class="nav-item nav-link me-2">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><?= esc($username) ?></a>
                                <div class="dropdown-menu m-0">
                                    <a href="<?= base_url('order'); ?>" class="dropdown-item">Transaksi</a>
                                    <a href="<?= base_url('logoutPelanggan'); ?>" class="dropdown-item">logout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

<!-- Checkout Page Start -->
<div class="container-fluid bg-light overflow-hidden py-0">
    <div class="container py-5">
        <h1 class="mb-4 wow fadeInUp" data-wow-delay="0.1s">Data Transaksi</h1>

        <!-- Alert Success/Error -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Data Order -->
        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center bg-white w-100">
                    <thead class="" style="background-color: #FF3F7F; color: white;">
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Kategori Akun</th>
                            <th>Tipe Akun</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Tgl Bayar</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Akun</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transaksiList)): ?>
                            <?php foreach ($transaksiList as $transaksi): ?>
                                <tr>
                                    <td><?= esc($transaksi['id']) ?></td>
                                    <td><?= esc($transaksi['nama_kategori']) ?></td>
                                    <td><?= esc($transaksi['tipe_akun']) ?></td>
                                    <td><?= esc($transaksi['durasi']) ?></td>
                                    <td>Rp <?= number_format($transaksi['harga_bayar'], 0, ',', '.') ?></td>
                                    <td><?= date('d M Y', strtotime($transaksi['tgl_pembayaran'])) ?></td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm" 
                                                style="border: 1px solid #FF3F7F; color: #FF3F7F;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalBukti<?= $transaksi['id'] ?>">
                                            <i class="fas fa-image me-1"></i> Lihat
                                        </button>
                                    </td>
                                    <td>
                                        <?php if ($transaksi['status_proses'] === 'diproses'): ?>
                                            <span class="badge bg-info">Diproses</span>
                                        <?php elseif ($transaksi['status_proses'] === 'disetujui'): ?>
                                            <span class="badge bg-success">Disetujui</span>
                                        <?php elseif ($transaksi['status_proses'] === 'selesai'): ?>
                                            <span class="badge bg-dark">Selesai</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
    <?php if ($transaksi['status_proses'] === 'diproses'): ?>
        <span style="color: #FF3F7F;" class="fw-semibold">Menunggu Diproses</span>

    <?php elseif ($transaksi['status_proses'] === 'disetujui' && !empty($transaksi['detail_akun_id'])): ?>
        <button type="button" 
                class="btn btn-sm" 
                style="border: 1px solid #FF3F7F; color: #FF3F7F;" 
                data-bs-toggle="modal" 
                data-bs-target="#modalAkun<?= $transaksi['id'] ?>">
            <i class="fas fa-eye me-1"></i> Lihat
        </button>

    <?php elseif (in_array($transaksi['status_proses'], ['ditolak', 'selesai'])): ?>
        <span class="text-muted">Tidak Tersedia</span>

    <?php else: ?>
        <span class="text-muted">Tidak Diketahui</span>
    <?php endif; ?>
</td>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada transaksi</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Bukti Pembayaran -->
<?php if (!empty($transaksiList)): ?>
    <?php foreach ($transaksiList as $transaksi): ?>
        <div class="modal fade" id="modalBukti<?= $transaksi['id'] ?>" tabindex="-1" aria-labelledby="modalBuktiLabel<?= $transaksi['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #FF3F7F;">
                        <h5 class="modal-title text-white" id="modalBuktiLabel<?= $transaksi['id'] ?>">
                            <i class="fas fa-receipt me-2"></i>Bukti Pembayaran - <?= esc($transaksi['id']) ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-3">
                            <img src="<?= base_url('assets/bukti_pembayaran/' . $transaksi['bukti_pembayaran']) ?>" 
                                 alt="Bukti Pembayaran" 
                                 class="img-fluid rounded border"
                                 style="max-height: 500px; object-fit: contain;">
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Total Transfer:</strong> Rp <?= number_format($transaksi['harga_bayar'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <a href="<?= base_url('assets/bukti_pembayaran/' . $transaksi['bukti_pembayaran']) ?>" 
                           download 
                           class="btn text-white" 
                           style="background-color: #28a745;">
                            <i class="fas fa-download me-2"></i>Download Bukti
                        </a>
                        <button type="button" class="btn text-white" style="background-color: #FF3F7F;" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

        <?php foreach ($transaksiList as $transaksi): ?>
    <?php if ($transaksi['status_proses'] === 'disetujui' && !empty($transaksi['detail_akun_id'])): ?>
        <div class="modal fade" id="modalAkun<?= $transaksi['id'] ?>" tabindex="-1" aria-labelledby="modalAkunLabel<?= $transaksi['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #FF3F7F;">
                        <h5 class="modal-title text-light" id="modalAkunLabel<?= $transaksi['id'] ?>">
                            Detail Akun - <?= esc($transaksi['nama_kategori']) ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Email Akun -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Akun:</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       value="<?= esc($transaksi['email_akun'] ?? '-') ?>" 
                                       id="email<?= $transaksi['id'] ?>" 
                                       readonly>
                                <button class="btn btn-outline-danger copy-btn" 
                                        data-target="email<?= $transaksi['id'] ?>">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Akun -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password Akun:</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       value="<?= esc($transaksi['password_akun'] ?? '-') ?>" 
                                       id="password<?= $transaksi['id'] ?>" 
                                       readonly>
                                <button class="btn btn-outline-danger copy-btn" 
                                        data-target="password<?= $transaksi['id'] ?>">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i> Simpan data ini baik-baik dan jangan dibagikan ke siapa pun.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn text-white" style="background-color: #FF3F7F;" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>


        <!-- Form Order -->
        <form action="<?= base_url('simpanTransaksi') ?>" method="POST" enctype="multipart/form-data" id="formOrder">
            <?= csrf_field() ?>
            
            <!-- Judul Data Order -->
            <div class="col-12 mt-5 text-center">
                <h2 class="fw-bold text-uppercase mb-4" style="color: #FF3F7F;">Silahkan Order</h2>
            </div>
            
            <div class="row g-4 wow fadeInUp" data-wow-delay="0.1s">
                <!-- Baris pertama -->
                <div class="col-md-4">
                    <div class="form-item w-100">
                        <label class="form-label my-2">Kategori Akun <span class="text-danger">*</span></label>
                        <select class="form-select" id="kategori_akun" name="kategori_akun" required>
                            <option value="" hidden selected>Pilih Kategori Akun</option>
                            <?php foreach ($kategoriList as $kategori): ?>
                                <option value="<?= $kategori['id'] ?>" 
                                        <?= ($selectedKategoriId == $kategori['id']) ? 'selected' : '' ?>
                                        data-akun='<?= json_encode($kategori['akun']) ?>'>
                                    <?= esc($kategori['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-item w-100">
                        <label class="form-label my-2">Tipe Akun <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipe_akun" name="tipe_akun" required disabled>
                            <option value="" hidden selected>Pilih Kategori Dulu</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-item w-100">
                        <label class="form-label my-2">Durasi <span class="text-danger">*</span></label>
                        <select class="form-select" id="durasi" name="akun_id" required disabled>
                            <option value="" hidden selected>Pilih Tipe Dulu</option>
                        </select>
                    </div>
                </div>
                
                <!-- Baris kedua -->
                <div class="col-md-4">
                    <div class="form-item w-100">
                        <label class="form-label my-2">Harga</label>
                        <input type="text" class="form-control" id="harga" placeholder="Rp 0" readonly>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-item w-100">
                        <label class="form-label my-2">Bukti Pembayaran <span class="text-danger">*</span></label>
                        <small class="text-muted d-block mb-2">
                            TF ke BCA 1234567800 a.n. Namira
                        </small>
                        <input type="file" class="form-control" name="bukti_pembayaran" accept="image/*" required>
                    </div>
                </div>
                
                <div class="col-md-4" style="margin-top: 64px;">
                    <button type="submit" class="btn border-secondary text-uppercase w-100 text-white" 
                            style="background-color: #FF3F7F;">
                        <i class="fas fa-shopping-cart me-2"></i> Order Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Checkout Page End -->

    <!-- Footer Start -->
<div class="container-fluid footer py-5 wow" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5 d-flex justify-content-between">

            <!-- Tentang Kami -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item">
                    <h4 class="mb-4" style="color: #FF3F7F;">Tentang Kami</h4>
                    <p class="mb-3">
                        Kami menyediakan berbagai akun premium seperti Netflix, Spotify, YouTube, dan lainnya dengan harga
                        terjangkau dan layanan cepat. Aman, legal, dan 100% terpercaya.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4" style="color: #FF3F7F;">CS / Sosial Media</h4>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fab fa-whatsapp me-2 text-success"></i> WhatsApp CS</a>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fab fa-telegram-plane me-2 text-info"></i> Telegram Channel</a>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fab fa-instagram me-2 text-danger"></i> Instagram</a>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fab fa-tiktok me-2 text-light"></i> TikTok</a>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-envelope me-2" style="color: #FF3F7F;"></i> Email: cs@akunpremium.id</a>
                    </div>
                </div>

            <!-- Newsletter / Kontak -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4" style="color: #FF3F7F;">Navigasi</h4>
                        <a href="#beranda" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-angle-right me-2"></i> Beranda</a>
                        <a href="#produk" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-angle-right me-2"></i> Produk</a>
                        <a href="#ulasan" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-angle-right me-2"></i> Ulasan</a>
                        <a href="#kontak" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-angle-right me-2"></i> Kontak</a>
                        <a href="#" class="" style="text-decoration: none; color: inherit;"><i class="fas fa-angle-right me-2"></i> Riwayat Transaksi</a>
                    </div>
                </div>
        </div>
    </div>
</div>
<!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4" style="background-color: #FF3F7F !important;">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-dark"><a href="#" class="border-bottom text-white "><i
                                class="fas fa-copyright text-light me-2"></i>2025 account-namira </a>, All right
                        reserved.</span>
                </div>
                <div class="col-md-6 text-center text-md-end text-white">

                    <!--/*** This template is free as long as you keep the below author's credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author's credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                   
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

        <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/wow/wow.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/owlcarousel/owl.carousel.min.js"></script>

<script>
document.addEventListener('click', function(e) {
    if (e.target.closest('.copy-btn')) {
        const btn = e.target.closest('.copy-btn');
        const inputId = btn.dataset.target;
        const input = document.getElementById(inputId);

        if (input) {
            navigator.clipboard.writeText(input.value);
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-copy"></i>';
            }, 1200);
        }
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategoriSelect = document.getElementById('kategori_akun');
    const tipeSelect = document.getElementById('tipe_akun');
    const durasiSelect = document.getElementById('durasi');
    const hargaInput = document.getElementById('harga');
    
    let currentAkunData = {};
    
    // Function untuk update tipe akun
    function updateTipeAkun() {
        const selectedOption = kategoriSelect.options[kategoriSelect.selectedIndex];
        const akunData = selectedOption.dataset.akun ? JSON.parse(selectedOption.dataset.akun) : {};
        
        currentAkunData = akunData;
        
        // Reset dropdown tipe dan durasi
        tipeSelect.innerHTML = '<option value="" hidden selected>Pilih Tipe Akun</option>';
        durasiSelect.innerHTML = '<option value="" hidden selected>Pilih Tipe Dulu</option>';
        hargaInput.value = '';
        
        // Disable durasi
        durasiSelect.disabled = true;
        
        // Check apakah kategori dipilih
        if (kategoriSelect.value === '') {
            tipeSelect.disabled = true;
            tipeSelect.innerHTML = '<option value="" hidden selected>Pilih Kategori Dulu</option>';
            return;
        }
        
        // Enable tipe select dan populate data
        tipeSelect.disabled = false;
        
        // Populate tipe akun dari database
        Object.keys(akunData).forEach(tipe => {
            const option = document.createElement('option');
            option.value = tipe;
            option.textContent = tipe;
            tipeSelect.appendChild(option);
        });
    }
    
    // Function untuk update durasi
    function updateDurasi() {
        const selectedTipe = tipeSelect.value;
        
        // Reset dropdown durasi dan harga
        durasiSelect.innerHTML = '<option value="" hidden selected>Pilih Durasi</option>';
        hargaInput.value = '';
        
        // Check apakah tipe dipilih
        if (selectedTipe === '') {
            durasiSelect.disabled = true;
            durasiSelect.innerHTML = '<option value="" hidden selected>Pilih Tipe Dulu</option>';
            return;
        }
        
        // Enable durasi select dan populate data
        durasiSelect.disabled = false;
        
        // Populate durasi dari database
        if (currentAkunData[selectedTipe]) {
            currentAkunData[selectedTipe].forEach(paket => {
                const option = document.createElement('option');
                option.value = paket.akun_id;
                option.textContent = paket.durasi;
                option.dataset.harga = paket.harga;
                durasiSelect.appendChild(option);
            });
        }
    }
    
    // Function untuk update harga
    function updateHarga() {
        const selectedOption = durasiSelect.options[durasiSelect.selectedIndex];
        if (selectedOption && selectedOption.dataset.harga) {
            const harga = parseInt(selectedOption.dataset.harga);
            hargaInput.value = 'Rp ' + harga.toLocaleString('id-ID');
        } else {
            hargaInput.value = '';
        }
    }
    
    // Event listeners
    kategoriSelect.addEventListener('change', updateTipeAkun);
    tipeSelect.addEventListener('change', updateDurasi);
    durasiSelect.addEventListener('change', updateHarga);
    
    // Trigger update jika ada kategori yang sudah dipilih (dari URL parameter)
    if (kategoriSelect.value) {
        updateTipeAkun();
    }
});
</script>

<script>
// Smooth scroll untuk link navbar
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Highlight menu saat scroll
window.addEventListener('scroll', function() {
    let scrollPosition = window.scrollY + 100;

    // Ambil semua section
    const sections = document.querySelectorAll('section, div[id]');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        const sectionId = section.getAttribute('id');

        // Cek apakah scroll position ada di section ini
        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            // Remove active class dari semua link
            navLinks.forEach(link => {
                link.classList.remove('active');
            });

            // Add active class ke link yang sesuai
            const activeLink = document.querySelector(`.navbar-nav .nav-link[href="#${sectionId}"]`);
            if (activeLink) {
                activeLink.classList.add('active');
            }
        }
    });
});
</script>
    <!-- Template Javascript -->
    <script src="<?= base_url('assets'); ?>/js/main.js"></script>
</body>

</html>
