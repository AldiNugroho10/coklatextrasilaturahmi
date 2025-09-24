<?php
include_once('includes/db.php');
// session_start();
?>
<div id="content-wrapper" class="d-flex flex-column">

  <!-- Main Content -->
  <div id="content">

    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

      <!-- Sidebar Toggle (Topbar) -->
      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
      </button>

      <!-- Topbar Search -->
      <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
          <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
            aria-label="Search" aria-describedby="basic-addon2">
          <div class="input-group-append">
            <button class="btn btn-primary" type="button">
              <i class="fas fa-search fa-sm"></i>
            </button>
          </div>
        </div>
      </form>

      <!-- Topbar Navbar -->
      <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
          <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-search fa-fw"></i>
          </a>
          <!-- Dropdown - Messages -->
          <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
            <form class="form-inline mr-auto w-100 navbar-search">
              <div class="input-group">
                <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                  aria-label="Search" aria-describedby="basic-addon2">
                <div class="input-group-append">
                  <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>

        <?php
        
// Function untuk mendapatkan jumlah transaksi baru
function getNewTransactions($lastCount) {
  global $koneksi;

  // Hitung jumlah total transaksi
  $query = "SELECT COUNT(*) as total FROM tbl_transaksi";
  $result = mysqli_query($koneksi, $query);
  if ($result) {
      $row = mysqli_fetch_assoc($result);
      $currentCount = $row['total'];

      // Hitung jumlah transaksi baru
      return max($currentCount - $lastCount, 0);
  }
  return 0;
}

// Inisialisasi jumlah transaksi terakhir jika belum ada
if (!isset($_SESSION['lastTransactionCount'])) {
  $_SESSION['lastTransactionCount'] = 0; 
}

// Hitung transaksi baru
$newTransactions = getNewTransactions($_SESSION['lastTransactionCount']);

// Update jumlah terakhir jika ada transaksi baru
if ($newTransactions > 0) {
  $_SESSION['lastTransactionCount'] += $newTransactions;
}
?>
        <!-- Nav Item - Alerts -->
        <li class="nav-item dropdown no-arrow mx-1">
          <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-bell fa-fw"></i>
            <!-- Counter - Alerts -->
            <?php if ($newTransactions > 0): ?>
            <span class="badge badge-danger badge-counter" id="notificationCount"><?= $newTransactions; ?>+</span>
            <?php endif; ?>
          </a>

          <?php
  // Query untuk mendapatkan tiket yang sudah terlewat waktu acara
  $queryExpiredTickets = "SELECT * FROM tbl_tiket WHERE DATE(tanggal_acara) < NOW();";
  $resultExpiredTickets = mysqli_query($conn, $queryExpiredTickets);
  $expiredTickets = mysqli_num_rows($resultExpiredTickets);

  // Query untuk mendapatkan transaksi baru
  $newTransactions = 0; // Ubah dengan query yang sesuai untuk mendapatkan jumlah transaksi baru
  $queryNewTransactions = "SELECT COUNT(*) as new_transactions FROM tbl_transaksi WHERE status = 'new'"; // Contoh query
  $resultNewTransactions = mysqli_query($conn, $queryNewTransactions);
  if ($row = mysqli_fetch_assoc($resultNewTransactions)) {
    $newTransactions = $row['new_transactions'];
  }
  ?>

          <!-- Dropdown - Alerts -->
          <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
            aria-labelledby="alertsDropdown">
            <h6 class="dropdown-header">Alerts Center</h6>

            <!-- Notifikasi Transaksi Baru -->
            <?php if ($newTransactions > 0): ?>
            <a class="dropdown-item d-flex align-items-center" href="rekap_penjualan.php" id="transactionNotification">
              <div class="mr-3">
                <div class="icon-circle bg-primary">
                  <i class="fas fa-file-alt text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500"><?= date('F j, Y'); ?></div>
                <span class="font-weight-bold"><?= $newTransactions; ?> Transaksi baru!</span>
              </div>
            </a>
            <?php else: ?>
            <div class="dropdown-item text-center small text-gray-500">No new transactions</div>
            <?php endif; ?>

            <!-- Notifikasi Tiket Kadaluarsa -->
            <?php if ($expiredTickets > 0): ?>
            <?php while ($ticket = mysqli_fetch_assoc($resultExpiredTickets)): ?>
            <a class="dropdown-item d-flex align-items-center" href="./kelola_tiket.php"
              id="ticket_<?= $ticket['id_tiket']; ?>">
              <div class="mr-3">
                <div class="icon-circle bg-danger">
                  <i class="fas fa-exclamation-triangle text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500"><?= date('F j, Y', strtotime($ticket['tanggal_acara'])); ?></div>
                <span class="font-weight-bold"><?= $ticket['jenis_tiket']; ?> - Acara Terlewat!</span>
                <div class="small text-gray-500"><?= $ticket['deskripsi']; ?></div>
              </div>
            </a>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="dropdown-item text-center small text-gray-500">Tidak ada tiket kadaluarsa</div>
            <?php endif; ?>
          </div>

        </li>



        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Hi,
              <?= htmlspecialchars($_SESSION['username']) ?></span>
            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
          </a>
          <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
            <!-- <a class="dropdown-item" href="#">
              <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
              Profil
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
              Settings
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
              Activity Log
            </a> -->
            <a class="dropdown-item" href="logout.php">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Logout
            </a>
            <!-- <div class="dropdown-divider"></div> -->

          </div>
        </li>
      </ul>
    </nav>
    <!-- Include jQuery (make sure this is before Bootstrap's JS) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Your custom script -->
    <script>
    $(document).ready(function() {
      $('#userDropdown').on('click', function(e) {
        $(this).next('.dropdown-menu').toggle();
      });
    });
    </script>
    <script>
    $(document).ready(function() {
      function fetchNotifications() {
        $.ajax({
          url: "../fetch_notifications.php",
          method: "GET",
          dataType: "json",
          success: function(data) {
            if (data.count > 0) {
              $("#notificationCount").text(data.count + "+");
            }
          }
        });
      }

      setInterval(fetchNotifications, 10000);
    });
    document.querySelectorAll('.dropdown-item').forEach(item => {
      item.addEventListener('click', function() {
        // Menyembunyikan notifikasi setelah diklik
        this.style.display = 'none';

        // Jika perlu, Anda bisa mengirimkan ID tiket ke server untuk menandai sebagai sudah dibaca
        // var ticketId = this.id.split('_')[1]; // Jika ID tiket ada pada elemen yang di-klik
        // console.log('ID Tiket:', ticketId);
      });
    });
    </script>