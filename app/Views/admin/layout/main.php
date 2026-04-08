
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Account</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= base_url('admin/assets/vendors/feather/feather.css'); ?>">
<link rel="stylesheet" href="<?= base_url('admin/assets/vendors/ti-icons/css/themify-icons.css'); ?>">
<link rel="stylesheet" href="<?= base_url('admin/assets/vendors/css/vendor.bundle.base.css'); ?>">

<link rel="stylesheet" href="<?= base_url('admin/assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css'); ?>">
<link rel="stylesheet" href="<?= base_url('admin/assets/js/select.dataTables.min.css'); ?>">

<link rel="stylesheet" href="<?= base_url('admin/assets/css/vertical-layout-light/style.css'); ?>">
<!-- Material Design Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <link rel="stylesheet" type="text/css" href="<?= base_url('admin'); ?>/js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="#"><span class="text-danger" style="font-size: large; font-weight: bold;">Account Namira</span></a>
        <a class="navbar-brand brand-logo-mini" href="#"><span class="text-danger" style="font-size: medium; font-weight: bold;">AN</span></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <i class="mdi mdi-logout text-primary" style="font-size: 26px;"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="<?= base_url('logoutAdmin'); ?>">
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      <div class="theme-setting-wrapper">
        <div id="settings-trigger"><i class="ti-settings"></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close ti-close"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
          <p class="settings-heading mt-2">HEADER SKINS</p>
          <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
          </div>
        </div>
      </div>
      
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
       <ul class="nav">
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('beranda'); ?>">
      <i class="mdi mdi-view-dashboard-outline menu-icon"></i>
      <span class="menu-title mt-1">Beranda</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('data_user'); ?>">
      <i class="mdi mdi-account-multiple-outline menu-icon"></i>
      <span class="menu-title mt-1">Data User</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('kategori'); ?>">
      <i class="mdi mdi-shape-outline menu-icon"></i>
      <span class="menu-title mt-1">Data Kategori Akun</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('akun'); ?>">
      <i class="mdi mdi-account-circle-outline menu-icon"></i>
      <span class="menu-title mt-1">Data Akun</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('detail'); ?>">
      <i class="mdi mdi-account-circle-outline menu-icon"></i>
      <span class="menu-title mt-1">Data Detail Akun</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('transaksi'); ?>">
      <i class="mdi mdi-cash-multiple menu-icon"></i>
      <span class="menu-title mt-1">Data Transaksi</span>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('ulasan'); ?>">
      <i class="mdi mdi-message-text-outline menu-icon"></i>
      <span class="menu-title mt-1">Data Ulasan</span>
    </a>
  </li>
</ul>

      </nav>
      <!-- partial -->
      <div class="main-panel">
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <!-- <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2021.  Premium <a href="https://www.bootstrapdash.com/" target="_blank">Bootstrap admin template</a> from BootstrapDash. All rights reserved.</span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ml-1"></i></span>
          </div>
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Distributed by <a href="https://www.themewagon.com/" target="_blank">Themewagon</a></span> 
          </div> -->
          <?= $this->renderSection('content'); ?>
        </footer>
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between mb-2">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
              <strong>Account</strong> - <strong>Namira</strong>
            </span> 
          </div>
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
              Copyright © 2025.
            </span>
          </div>
        </footer>  
        <!-- partial -->
      </div>  
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="<?= base_url('admin/assets/vendors/js/vendor.bundle.base.js'); ?>"></script>
<script src="<?= base_url('admin/assets/vendors/chart.js/Chart.min.js'); ?>"></script>
<script src="<?= base_url('admin/assets/vendors/datatables.net/jquery.dataTables.js'); ?>"></script>
<script src="<?= base_url('admin/assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/dataTables.select.min.js'); ?>"></script>

<script src="<?= base_url('admin/assets/js/off-canvas.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/hoverable-collapse.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/template.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/settings.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/todolist.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/dashboard.js'); ?>"></script>
<script src="<?= base_url('admin/assets/js/Chart.roundedBarCharts.js'); ?>"></script>
  <!-- End custom js for this page-->
</body>

</html>

