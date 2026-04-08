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

.header-carousel.owl-carousel {
    pointer-events: none !important; /* Nonaktifkan semua interaksi */
}

/* Tapi tetap aktifkan tombol navigasi jika ada */
.header-carousel.owl-carousel .owl-nav {
    pointer-events: auto !important;
}

/* Atur posisi tombol navigasi di bawah carousel */
.productList-carousel .owl-nav {
    position: relative;
    margin-top: 20px !important;
    text-align: center;
}

.productList-carousel .owl-nav button {
    position: relative !important;
    top: auto !important;
    transform: none !important;
    margin: 0 10px !important;
}
   
.package-info {
    text-align: left;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
}

.package-item h6 {
    font-size: 0.9rem;
    margin-bottom: 8px;
}

.package-info .small {
    font-size: 0.85rem;
    margin-bottom: 5px;
}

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

/* Smooth scroll behavior */
html {
    scroll-behavior: smooth;

    .rating-input label {
    font-size: 2rem;
    color: #ccc;
    cursor: pointer;
    transition: color 0.2s ease;
}

.rating-input input:checked ~ label i,
.rating-input label:hover i,
.rating-input label:hover ~ label i {
    color: #ffcc00;
}

    .rating-input input {
    display: none;
}

}

/* Offset untuk fixed navbar */
section, div[id] {
    scroll-margin-top: 80px;
}

.product-details .btn {
        transition: all 0.3s ease;
        border-radius: 30px;
    }
    .product-details .btn:hover {
        background-color: #ff0000;
        color: #fff;
        transform: translateY(-3px);
    }

</style>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border" style="width: 3rem; height: 3rem; background-color: #FF3F7F;" role="status">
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
                            <a href="#beranda" class="nav-item nav-link active">Beranda</a>
                            <a href="#produk" class="nav-item nav-link">Produk</a>
                            <a href="#ulasan" class="nav-item nav-link">Ulasan</a>
                            <a href="#kontak" class="nav-item nav-link me-2">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <a href="contact.html" class="nav-item nav-link me-2 invisible">Kontak</a>
                            <div class="nav-item">
                                <a href="<?= base_url('login'); ?>" class="nav-link">Login</a>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
<div class="container-fluid carousel bg-light px-0" id="beranda">
    <div class="row g-0 justify-content-center">
        <div class="col-12">
            <div class="header-carousel owl-carousel bg-light py-5">
                <!-- Slide 1 -->
                <div class="row g-0 header-carousel-item align-items-center">
                    <div class="col-xl-6 carousel-img wow" data-wow-delay="0.1s">
                        <img src="<?= base_url('assets'); ?>/img/carousel-1.png" class="img-fluid w-100" alt="Image">
                    </div>
                    <div class="col-xl-6 carousel-content p-4">
                        <h4 class="text-uppercase fw-bold mb-4 wow" data-wow-delay="0.1s"
                            style="letter-spacing: 3px;">Akun Premium Termurah</h4>
                        <h1 class="display-3 text-capitalize mb-4 wow" data-wow-delay="0.3s">
                            Nikmati Netflix, Spotify, YouTube & Lainnya Tanpa Batas!
                        </h1>
                        <p class="text-dark wow" data-wow-delay="0.5s">
                            Dapatkan akun premium 100% legal & aktif instan. Aman, cepat, dan terpercaya.
                        </p>
                        <a class="btn rounded-pill py-3 px-5 wow text-dark" style="background-color: #FF3F7F; color: #fff !important;" data-wow-delay="0.7s"
                            href="#produk">Lihat Produk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->


<!-- Our Products Start -->
<div class="container-fluid product py-5" id="produk">
    <div class="container py-5">
        <div class="tab-class">
            <div class="row g-4">
                <div class="col-lg-4 text-start wow mb-5" data-wow-delay="0.1s">
                    <h1>Kategori Akun</h1>
                </div>
            </div>
            <div class="tab-content">
                <div id="tab-1" class="tab-pane show p-0 active">
                    <div class="row g-4">
                        <?php foreach ($kategoriList as $kategori): ?>
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="product-item rounded wow">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">
                                            <img src="<?= base_url('assets/produk/' . $kategori['foto']) ?>"
                                                class="img-fluid w-100 rounded-top"
                                                alt="<?= esc($kategori['nama_kategori']) ?>">
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="#" class="d-block mb-2 text-secondary">Akun</a>
                                            <h4 class="d-block mb-3"><?= esc($kategori['nama_kategori']) ?></h4>

                                            <div class="package-info mb-3">
                                                <?php foreach ($kategori['akun'] as $tipe => $paketList): ?>
                                                    <div class="package-item border-bottom pb-2 mb-2">
                                                        <h6 class="mb-2" style="color: #FF3F7F;"><?= esc($tipe) ?></h6>
                                                        <?php foreach ($paketList as $paket): ?>
                                                            <div class="d-flex justify-content-between small">
                                                                <span><?= esc($paket['durasi']) ?></span>
                                                                <span class="fw-bold">Rp <?= number_format($paket['harga'], 0, ',', '.') ?></span>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="product-details">
                                                <?php if (session()->get('isLoggedIn')): ?>
    <!-- Kalau sudah login -->
    <a href="<?= base_url('order/' . $kategori['id']) ?>" 
       class="btn btn-sm px-3 w-100 btn-beli" 
       style="background-color: #FF3F7F; color: #fff;">
       <i class="fa fa-tags me-2"></i> Beli Sekarang
    </a>
<?php else: ?>
    <!-- Kalau belum login -->
    <button type="button" 
            onclick="alertBeli()" 
            class="btn btn-sm px-3 w-100 btn-beli" 
            style="background-color: #FF3F7F; color: #fff;">
        <i class="fa fa-tags me-2"></i> Beli Sekarang
    </button>
<?php endif; ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Products End -->

<!-- Ulasan Section Start -->
<div class="container-fluid products productList overflow-hidden" id="ulasan">
    <div class="container products-mini py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h4 class="border-bottom border-2 d-inline-block p-2" style="color: #FF3F7F; border-color: #FF3F7F !important;">Ulasan Pengguna</h4>
            <h1 class="mb-0 display-3">Apa Kata Mereka?</h1>
        </div>

        <div class="productList-carousel owl-carousel pt-4">
            <?php if (!empty($ulasans)) : ?>
                <?php foreach ($ulasans as $u) : ?>
                    <div class="productList-item">
                        <div class="products-mini-item border p-4 bg-white rounded-3 shadow-sm">
                            <p class="mb-4"><?= esc($u['ulasan']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1 text-dark"><?= esc($u['nama']); ?></h5>
                                    <div class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <?php if ($i <= $u['rating']) : ?>
                                                <i class="fas fa-star"></i>
                                            <?php else : ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <small class="text-muted"><?= date('d M Y', strtotime($u['created_at'])); ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-center text-muted">Belum ada ulasan, jadilah yang pertama!</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Ulasan Section End --> 

    <!-- Bestseller Products Start -->
    <div class="container-fluid products pb-5" id="ulasan">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                <h4 class="mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow" style="color: #FF3F7F; border-color: #FF3F7F !important;"
                    data-wow-delay="0.1s">Berikan Ulasan Anda</h4>
                <p class="mb-0 wow" data-wow-delay="0.2s">Silakan beri rating dan tuliskan pendapat Anda di bawah ini. Feedback jujur dari Anda sangat berarti agar kami bisa
    terus jadi tempat langganan akun premium paling terpercaya!</p>
            </div>
            <!-- gue mau disini ada form untuk mengisi ulasan -->
             <!-- Ulasan Section Start -->
<div class="row justify-content-center mt-5 wow" data-wow-delay="0.3s">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-5">

                <form action="<?= base_url('ulasan/store') ?>" 
                    method="POST"
                    onsubmit="<?php if (!session()->get('isLoggedIn')): ?>alertUlasan(); return false;<?php endif; ?>">
                    <!-- Rating Bintang -->
                    <div class="mb-4 text-center">
                        <label class="form-label fw-semibold mb-3">Rating Anda</label>
                        <div class="rating-input d-flex justify-content-center flex-row-reverse gap-2">
                            <input type="radio" name="rating" value="5" id="star5" required>
                            <label for="star5" class="star"><i class="fa fa-star"></i></label>

                            <input type="radio" name="rating" value="4" id="star4">
                            <label for="star4" class="star"><i class="fa fa-star"></i></label>

                            <input type="radio" name="rating" value="3" id="star3">
                            <label for="star3" class="star"><i class="fa fa-star"></i></label>

                            <input type="radio" name="rating" value="2" id="star2">
                            <label for="star2" class="star"><i class="fa fa-star"></i></label>

                            <input type="radio" name="rating" value="1" id="star1">
                            <label for="star1" class="star"><i class="fa fa-star"></i></label>
                        </div>
                        <small class="text-muted d-block mt-2">Klik bintang untuk memberi rating</small>
                    </div>

                    <!-- Teks Ulasan -->
                    <div class="mb-4">
                        <label for="ulasan" class="form-label fw-semibold">Tulis Ulasan</label>
                        <textarea 
                            name="ulasan" 
                            id="ulasan" 
                            class="form-control" 
                            rows="5" 
                            placeholder="Ceritakan pengalaman Anda..." 
                            required
                            style="resize: vertical;"
                        ></textarea>
                    </div>

                    <!-- Upload Foto (opsional) -->
                    <!-- <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">Upload Foto (Opsional)</label>
                        <input type="file" class="form-control" name="foto" id="foto" accept="image/*">
                    </div> -->

                   <!-- Tombol Kirim -->
                    <div class="text-center">
        <button type="submit" class="btn px-5 py-2 rounded-pill" 
                style="background-color: #FF3F7F !important; color: #fff !important; border: none !important;">
            <i class="fa fa-paper-plane me-2"></i> Kirim Ulasan
        </button>
    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Ulasan Section End -->

        </div>
    </div>
    <!-- Bestseller Products End -->

    <!-- Footer Start -->
<div class="container-fluid footer py-5 wow" data-wow-delay="0.2s" id="kontak">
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
                    <span class="text-dark"><a href="#" class="border-bottom text-white"><i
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function alertBeli() {
        Swal.fire({
            icon: 'warning',
            title: 'Login Terlebih Dahulu!',
            text: 'Kamu perlu login dulu sebelum membeli akun.',
            confirmButtonText: 'OK',
            confirmButtonColor: '#FF3F7F',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('login') ?>';
            }
        });
    }
</script>

<script>
    function alertUlasan() {
        Swal.fire({
            icon: 'warning', 
            title: 'Login Terlebih Dahulu!',
            text: 'Kamu perlu login dulu sebelum memberikan ulasan.',
            confirmButtonText: 'OK',
            confirmButtonColor: '#FF3F7F',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('login') ?>';
            }
        });
    }
</script>


<script>
$(document).ready(function() {
    const isLoggedIn = <?= json_encode($isLoggedIn) ?>;

    // Tombol "Beli Sekarang"
    $('.btn-beli').on('click', function(e) {
        if (!isLoggedIn) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Login Dulu!',
                text: 'Kamu harus login untuk bisa membeli produk.',
                confirmButtonText: 'Login',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = "<?= base_url('login') ?>";
            });
        }
    });

    // Form Ulasan
    $('form[action*="ulasan/store"]').on('submit', function(e) {
        if (!isLoggedIn) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Login Dulu!',
                text: 'Mamu harus login untuk memberikan ulasan.',
                confirmButtonText: 'Login',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = "<?= base_url('login') ?>";
            });
        }
    });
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
    let scrollPosition = window.scrollY + 100; // Offset untuk navbar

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