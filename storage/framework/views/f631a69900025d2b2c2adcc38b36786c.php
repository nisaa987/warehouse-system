<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e(config('app.name', 'Gudang App')); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap');

    :root {
      --main-dark: #0a1a2f;
      --accent-color: #5a8dee;
      --soft-dark: #1c2237;
      --overlay-bg: rgba(0,0,0,0.5);
      --toast-bg: #2a2f45;
    }

    body, html {
      height: 100%;
      font-family: 'Inter', sans-serif;
      background: #f5f7fa;
      overflow-x: hidden;
    }

    .navbar.bg-custom-dark {
      background-color: var(--main-dark) !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .navbar-brand {
      font-weight: 700;
      letter-spacing: 1px;
      cursor: pointer;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: var(--main-dark);
      color: white;
      position: fixed;
      left: 0;
      top: 0;
      transform: translateX(-100%);
      transition: transform 0.3s ease;
      z-index: 1001;
      box-shadow: 2px 0 12px rgba(0,0,0,0.2);
    }

    .sidebar.show { transform: translateX(0); }

    .sidebar .nav-link,
    .sidebar .btn {
      color: white;
      font-weight: 500;
      margin-bottom: 3px;
      border-radius: 6px;
      transition: all 0.2s;
    }

    .sidebar .nav-link:hover,
    .sidebar .btn:hover {
      background-color: #122b4a;
      padding-left: 12px;
    }

    .content {
      transition: margin-left 0.3s ease;
      padding-top: 80px;
      padding-bottom: 50px;
    }

    .content.shift { margin-left: 250px; }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--overlay-bg);
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease;
      z-index: 1000;
      backdrop-filter: blur(2px);
    }

    .overlay.show {
      opacity: 1;
      visibility: visible;
    }

    .avatar-img {
      border: 2px solid white;
      object-fit: cover;
      transition: transform 0.2s;
    }

    .avatar-img:hover { transform: scale(1.1); cursor: pointer; }

    #showToastBtn { cursor: pointer; transition: all 0.2s; }
    #showToastBtn:hover { color: var(--accent-color); }

    .toast-custom {
      background: var(--toast-bg);
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.4);
      color: #fff;
      font-size: 0.85rem;
      min-width: 250px;
      max-width: 280px;
    }

    .toast-custom .toast-body { padding: 10px 12px; }
    .toast-custom .btn-close { filter: brightness(1.2); }
  </style>
</head>
<body>

<?php
  $isLoginPage = Request::is('login');
?>

<?php if(!$isLoginPage): ?>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-custom-dark navbar-dark fixed-top">
    <div class="container-fluid">
      <span class="navbar-brand mb-0 h1" onclick="toggleSidebar()">
        <i class="fas fa-bars me-2"></i>Inventory
      </span>
      <div class="d-flex ms-auto align-items-center">
        <?php if(auth()->guard()->check()): ?>
          <span id="showToastBtn" class="text-white me-3">Halo, <?php echo e(Auth::user()->name); ?></span>
          <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->name)); ?>" 
               alt="Profile" class="rounded-circle avatar-img" width="35" height="35" 
               id="showToastBtnImg">
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <ul class="nav flex-column p-3 pt-5">
      <li class="nav-item">
        <a href="<?php echo e(url('/dashboard')); ?>" class="nav-link"><i class="fas fa-home me-2"></i> Dashboard</a>
      </li>
      <li class="nav-item">
        <a href="<?php echo e(url('/user')); ?>" class="nav-link"><i class="fas fa-users me-2"></i> Pengguna</a>
      </li>

      <!-- Barang -->
      <button class="btn w-100 text-start" data-bs-toggle="collapse" data-bs-target="#barangMenu">
        <i class="fas fa-box-open me-2"></i> Barang
      </button>
      <div class="collapse ps-3" id="barangMenu">
        <a href="<?php echo e(route('barang.index')); ?>" class="nav-link"><i class="fas fa-boxes me-2"></i> Data Barang</a>
        <a href="<?php echo e(route('barang_masuk.index')); ?>" class="nav-link"><i class="fas fa-boxes-packing me-2"></i> Barang Masuk</a>
        <a href="<?php echo e(route('barang_keluar.index')); ?>" class="nav-link"><i class="fas fa-truck me-2"></i> Barang Keluar</a>
      </div>

      <!-- Laporan -->
      <button class="btn w-100 text-start" data-bs-toggle="collapse" data-bs-target="#laporanMenu">
        <i class="fas fa-chart-line me-2"></i> Laporan
      </button>
      <div class="collapse ps-3" id="laporanMenu">
        <a href="<?php echo e(url('/laporan/masuk')); ?>" class="nav-link">
          <i class="fas fa-arrow-up me-2"></i> Masuk
        </a>
        <a href="<?php echo e(url('/laporan/keluar')); ?>" class="nav-link">
          <i class="fas fa-arrow-down me-2"></i> Keluar
        </a>
      </div>

      <!-- Logout -->
      <li class="nav-item mt-2">
        <form action="<?php echo e(route('logout')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <button type="submit" class="btn text-white w-100 text-start">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
          </button>
        </form>
      </li>
    </ul>
  </div>

  <!-- Overlay -->
  <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

  <!-- Toast Notification -->
  <?php if(session('last_login_user')): ?>
  <div class="position-fixed top-0 end-0 p-3" style="z-index: 2000">
    <div id="loginToast" class="toast toast-custom align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>
  <?php endif; ?>
<?php endif; ?>

<!-- Konten utama -->
<div class="content" id="mainContent">
  <div class="container">
    <?php echo $__env->yieldContent('content'); ?>
  </div>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('show');
    content.classList.toggle('shift');
    overlay.classList.toggle('show');
  }

  function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('mainContent');
    const overlay = document.getElementById('overlay');
    sidebar.classList.remove('show');
    content.classList.remove('shift');
    overlay.classList.remove('show');
  }

  document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") closeSidebar();
  });

  // Toast muncul saat klik nama/avatar
  <?php if(session('last_login_user')): ?>
  document.addEventListener("DOMContentLoaded", function() {
    const toastEl = document.getElementById('loginToast');
    const toastBody = toastEl.querySelector('.toast-body');
    const showBtns = [
      document.getElementById('showToastBtn'),
      document.getElementById('showToastBtnImg')
    ];

    const currentUser = "<?php echo e(Auth::check() ? Auth::user()->name : ''); ?>";
    const lastUser = "<?php echo e(session('last_login_user')); ?>";

    const now = new Date();
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit' };
    const loginTime = now.toLocaleString('id-ID', options);

    toastBody.innerHTML = `
      <div style="font-weight: 500; font-size: 0.85rem; margin-bottom: 2px;">
        <i class="fas fa-user-check me-1"></i> <strong>Sedang login:</strong> ${currentUser || 'Guest'}
      </div>
      <div style="font-weight: 500; font-size: 0.85rem; margin-bottom: 2px;">
        <i class="fas fa-user-plus me-1"></i> <strong>Baru login:</strong> ${lastUser}
      </div>
      <div style="font-weight: 400; font-size: 0.8rem; color:#ccc;">
        <i class="fas fa-clock me-1"></i> Login: ${loginTime}
      </div>
    `;

    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    showBtns.forEach(btn => { if (btn) btn.addEventListener('click', () => toast.show()); });
  });
  <?php endif; ?>
</script>

</body>
</html>
<?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/layouts/app.blade.php ENDPATH**/ ?>