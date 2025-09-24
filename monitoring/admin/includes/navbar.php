<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
    <div class="sidebar-brand-text mx-3">Admin Tiket Konser</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item" id="dashboard-item">
    <a class="nav-link" href="index.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">Manajemen Tiket</div>

  <!-- Nav Item - Kategori Tiket -->
  <li class="nav-item" id="kategori-tiket-item">
    <a class="nav-link" href="kelola_tiket.php">
      <i class="fas fa-ticket-alt"></i>
      <span>Kategori Tiket</span>
    </a>
  </li>

  <!-- Nav Item - Pembeli -->
  <li class="nav-item" id="daftar-pembeli-item">
    <a class="nav-link" href="daftar_pembeli.php">
      <i class="fas fa-users"></i>
      <span>Daftar Pembeli</span>
    </a>
  </li>

  <!-- Nav Item - Rekap Penjualan -->
  <li class="nav-item" id="rekap-penjualan-item">
    <a class="nav-link" href="rekap_penjualan.php">
      <i class="fas fa-chart-bar"></i>
      <span>Rekap Penjualan</span>
    </a>
  </li>
  <!-- Divider -->
  <hr class="sidebar-divider">


  <!-- Sidebar Toggler -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>
  
</ul>

<!-- JavaScript to set active class -->
<script>
  // Get current page
  var currentPage = window.location.pathname.split("/").pop();

  // Set active class to the corresponding menu item
  switch(currentPage) {
    case 'index.php':
      document.getElementById('dashboard-item').classList.add('active');
      break;
    case 'kelola_tiket.php':
      document.getElementById('kategori-tiket-item').classList.add('active');
      break;
    case 'daftar_pembeli.php':
      document.getElementById('daftar-pembeli-item').classList.add('active');
      break;
    case 'rekap_penjualan.php':
      document.getElementById('rekap-penjualan-item').classList.add('active');
      break;
    default:
      // Optionally, you can add logic for other pages
      break;
  }

  // Optionally, for additional control, you can add click event listeners
  document.querySelectorAll('.nav-item').forEach(function(item) {
    item.addEventListener('click', function() {
      // Remove 'active' class from all items
      document.querySelectorAll('.nav-item').forEach(function(navItem) {
        navItem.classList.remove('active');
      });
      // Add 'active' class to the clicked item
      this.classList.add('active');
    });
  });
</script>
