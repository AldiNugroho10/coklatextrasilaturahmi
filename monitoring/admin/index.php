<?php

session_start();
if ($_SESSION['role'] !== "admin") {
  header("Location: ./../../auth/login.php");
  exit;
}

include("includes/header.php"); 
include("includes/db.php");
include("includes/navbar.php");
include("includes/topbar.php");

?>



</nav>
<div class="container-fluid">

  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
      Rekap Penjualan Tiket
    </h1>
    <a href="export.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
    <i class="fas fa-download fa-sm text-white-50"></i> Export to Excel
</a>


    <a href="#addAdminModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal"
      data-target="#addAdminModal"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Stok Tiket</a>

    <div class="modal fade" id="addAdminModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
      aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Tambah Stok Tiket</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="code.php" method="POST">

            <div class="modal-body">
              <div class="form-group">
                <label>Stok Tiket</label>
                <input type="number" name="stok_tiket" class="form-control" placeholder="Masukkan Jumlah Stok" required>
              </div>
              <div class="form-group">
                <label>Jenis Tiket</label>
                <select name="jenis_tiket" class="form-control" required>
                  <option value="presale">Pre - Sale</option>
                  <option value="vip">VIP</option>
                  <option value="reguler">Reguler</option>
                </select>
              </div>
              <div class="form-group">
                <label>Tanggal Acara</label>
                <input type="date" name="tanggal_acara" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Waktu Acara</label>
                <input type="time" name="waktu_acara" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Deskripsi Tiket</label>
                <textarea name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi Acara"
                  rows="3"></textarea>
              </div>
              <div class="form-group">
                <label>Harga Tiket</label>
                <input type="number" name="harga_tiket" class="form-control" placeholder="Masukkan Harga Tiket"
                  required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" name="registerbtn" class="btn btn-primary">Save</button>
            </div>


          </form>

        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-body text-center">
          <i class="fas fa-check-circle fa-3x text-success"></i>
          <h4 class="mt-3">Stok Tiket Berhasil Ditambahkan!</h4>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <?php if (isset($_SESSION['success'])): ?>
  <script>
  $(document).ready(function() {
    $('#successModal').modal('show');
  });
  </script>
  <?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
  <?php endif; ?>


  <!-- Content Row -->
  <div class="row">

    <?php
// Query to fetch the total count of tickets
$query = "SELECT COUNT(*) AS jumlah_tiket FROM tbl_tiket";
$query_run = mysqli_query($con, $query);

// Fetch the result
$row = mysqli_fetch_assoc($query_run);
$count = $row['jumlah_tiket'];  // Get the count value
?>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Daftar Jenis Tiket
              </div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $count; // Display the count of 'PB 1F (TANPA BELALAI)' ?>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-calendar fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


    <?php
// Query untuk menjumlahkan stok_tiket dari tabel tbl_tiket
$query = "
    SELECT SUM(stok_tiket) AS total_tiket_tersedia
    FROM tbl_tiket;
";

// Eksekusi query
$querKy_run = mysqli_query($con, $query);

// Ambil hasil query dan set nilai default jika NULL
$total_tiket_tersedia = 0;
if ($query_run) {
    $row = mysqli_fetch_assoc($query_run);
    $total_tiket_tersedia = $row['total_tiket_tersedia'] ?? 0; // Nilai default adalah 0
}

// Anda bisa menutup koneksi jika sudah tidak digunakan (opsional)
// mysqli_close($con);

?>

<!-- Earnings (Monthly) Card Example -->
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Tiket Tersedia
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?php echo $total_tiket_tersedia; ?>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>


    <?php
// Query untuk menghitung total tiket terjual
$query = "SELECT SUM(jumlah_tiket) AS tiket_terjual FROM tbl_transaksi";
$query_run = mysqli_query($con, $query);

// Menginisialisasi total_terjual
$total_terjual = 0;

// Memastikan query berhasil dijalankan
if ($query_run) {
    $row = mysqli_fetch_assoc($query_run);
    $total_terjual = $row['tiket_terjual'] ?? 0; // Gunakan 0 jika NULL
} else {
    // Tangani error jika query gagal
    error_log("Error executing query: " . mysqli_error($con));
}

// Tidak wajib menutup koneksi jika skrip terus berjalan
// mysqli_close($con);

?>


<!-- Earnings (Monthly) Card Example -->
<div class="col-xl-3 col-md-6 mb-4">
  <div class="card border-left-info shadow h-100 py-2">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tiket Terjual</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800">
            <?php echo number_format($total_terjual); // Menampilkan total tiket terjual dalam format angka ?></div>
          <div class="row no-gutters align-items-center">
            <div class="col-auto">
              <!-- Removed percentage display -->
            </div>
            <div class="col">
              <div class="">
                <div class="progress-bar bg-info" role="progressbar" style="width: 100%" aria-valuenow="100"
                  aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-auto">
          <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
        </div>
      </div>
    </div>
  </div>
</div>
  




    <?php
$query = "
    SELECT COUNT(DISTINCT t.id_user) AS total_pembeli
    FROM tbl_transaksi t
    JOIN tbl_user u ON t.id_user = u.id
";
$query_run = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($query_run);

// Mendapatkan jumlah pembeli
$pembeli_count = $row['total_pembeli'];

?>
    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                Daftar Pembeli</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $pembeli_count; // Display the total count ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-comments fa-2x text-gray-300"></i>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <!-- Content Row -->
      <div class="row">

        <div class="col-xl-8 col-lg-10">
          <?php
// Establish database connection
$conn = new mysqli('localhost', 'root', '', 'belajar');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query for Bar Chart Data (Tiket Sold)
$queryBarChart = "SELECT tbl_tiket.jenis_tiket, SUM(tbl_transaksi.jumlah_tiket) as total_terjual 
FROM tbl_transaksi 
JOIN tbl_tiket ON tbl_transaksi.id_tiket = tbl_tiket.id_tiket 
GROUP BY tbl_tiket.jenis_tiket;
";
$resultBarChart = $conn->query($queryBarChart);

// Query for Pie Chart Data (Tiket Sold by Type)
$queryPieChart = "SELECT jenis_tiket, COUNT(*) as jumlah FROM tbl_tiket GROUP BY jenis_tiket";
$resultPieChart = $conn->query($queryPieChart);

// Query for Area Chart Data (Ticket Stock and Sold)
$queryAreaChart = "SELECT tanggal_acara, stok_tiket, jumlah_tiket FROM tbl_tiket";
$resultAreaChart = $conn->query($queryAreaChart);

// Fetching the data for the charts
$barChartLabels = [];
$barChartData = [];
while ($row = $resultBarChart->fetch_assoc()) {
    $barChartLabels[] = $row['jenis_tiket'];
    $barChartData[] = $row['total_terjual'];
}

$pieChartLabels = [];
$pieChartData = [];
while ($row = $resultPieChart->fetch_assoc()) {
    $pieChartLabels[] = $row['jenis_tiket'];
    $pieChartData[] = $row['jumlah'];
}

$areaChartLabels = [];
$areaChartData = [];
while ($row = $resultAreaChart->fetch_assoc()) {
    $areaChartLabels[] = $row['tanggal_acara'];
    $areaChartData[] = ['stok' => $row['stok_tiket'], 'terjual' => $row['jumlah_tiket']];
}

$conn->close();
?>

          <!-- Area Chart -->
          <div class="card shadow mb-2">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Area Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-area">
                <canvas id="myAreaChart"></canvas>
              </div>
            </div>
          </div>

          <!-- Bar Chart -->
          <div class="card shadow mb-2">
            <div class="card-header py-3 margin-left-100">
              <h6 class="m-0 font-weight-bold text-primary">Bar Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-bar">
                <canvas id="myBarChart"></canvas>
              </div>
            </div>
          </div>

        </div>
        <!-- Donut Chart -->
        <div class="col-xl-4 col-lg-5">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Donut Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-pie pt-4">
                <canvas id="myPieChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart
    var ctxBar = document.getElementById('myBarChart').getContext('2d');
    var myBarChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($barChartLabels); ?>,
            datasets: [{
                label: 'Jumlah Tiket Terjual',
                data: <?php echo json_encode($barChartData); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart
    var ctxPie = document.getElementById('myPieChart').getContext('2d');
    var myPieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($pieChartLabels); ?>,
            datasets: [{
                label: 'Jenis Tiket',
                data: <?php echo json_encode($pieChartData); ?>,
                backgroundColor: ['#FF5733', '#33FF57', '#3357FF'],
                borderColor: '#ffffff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw + ' Tiket';
                        }
                    }
                }
            }
        }
    });
    function fetchNotifications() {
    $.ajax({
      url: 'notifikasi.php',
      method: 'GET',
      success: function(data) {
        const result = JSON.parse(data);
        const newTransactions = result.new_transactions;

        // Update badge counter
        const badge = $('.badge-counter');
        if (newTransactions > 0) {
          badge.text(newTransactions).removeClass('d-none');
        } else {
          badge.addClass('d-none');
        }
      }
    });
  }

  // Fetch notifications every 10 seconds
  setInterval(fetchNotifications, 10000);
  fetchNotifications(); // Initial call

  $('#alertsDropdown').on('click', function() {
    $.ajax({
      url: 'notifikasi_read.php',
      method: 'POST',
      success: function() {
        fetchNotifications(); // Refresh notifications after marking as read
      }
    });
  });

    // Area Chart
    var ctxArea = document.getElementById('myAreaChart').getContext('2d');
    var myAreaChart = new Chart(ctxArea, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($areaChartLabels); ?>,
            datasets: [{
                label: 'Stok Tiket',
                data: <?php echo json_encode(array_column($areaChartData, 'stok')); ?>,
                fill: true,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            },
            {
                label: 'Tiket Terjual',
                data: <?php echo json_encode(array_column($areaChartData, 'terjual')); ?>,
                fill: true,
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.dataset.label + ': ' + tooltipItem.raw + ' Tiket';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>



<?php 
    include('includes/footer.php'); 
    include('includes/scripts.php');
?>