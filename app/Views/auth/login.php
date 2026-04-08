
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Account Login</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= base_url('admin/assets/vendors/feather/feather.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('admin/assets/vendors/ti-icons/css/themify-icons.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('admin/assets/vendors/css/vendor.bundle.base.css'); ?>">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
   <link rel="stylesheet" href="<?= base_url('admin/assets/css/vertical-layout-light/style.css'); ?>">
  <!-- endinject -->
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo text-center">
                <h3><span class="text-primary">Account Namira</span></h3>
              </div>
              <h4 class="text-center">Login ke Akunmu</h4>
              <h6 class="font-weight-light text-center">Masuk untuk mengakses semua layanan.</h6>
              <!-- Flash messages -->
                <?php if (session()->getFlashdata('error')): ?>
                  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
              <form action="<?= base_url('login/autentikasi'); ?>" method="post" class="pt-3">
                <?php csrf_field(); ?>
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="exampleInputEmail1" 
                  placeholder="Masukkan username atau email"
                  name="login" value="<?= esc(old('login')) ?>">
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="exampleInputPassword1" 
                  placeholder="Masukkan password" name="password" required>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                        Login
                    </button>
                </div>
                <div class="my-2 d-flex justify-content-start align-items-start mt-3">
                  <a href="<?= base_url('/'); ?>" class="auth-link text-black">Kembali</a>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Belum punya akun ? <a href="<?= base_url('register'); ?>" class="text-primary">Buat akun</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
     <script src="<?= base_url('admin/assets/vendors/js/vendor.bundle.base.js'); ?>"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
<script src="<?= base_url('admin/assets/js/off-canvas.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/hoverable-collapse.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/template.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/settings.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/todolist.js'); ?>"></script>
  <!-- endinject -->
</body>

</html>
