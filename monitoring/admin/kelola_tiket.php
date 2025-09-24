<?php 
// session_start();
if (isset($_SESSION['sslogin'])) {
  header("Location: ./../../auth/logout.php");
  exit;
}
session_start(); // Pastikan session dimulai
include('includes/header.php');
include('includes/navbar.php');
include('includes/topbar.php');

// Koneksi ke database
include('includes/db.php');

// Cek koneksi database
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Script untuk menampilkan modal jika data berhasil ditambahkan
if (isset($_SESSION['success'])): ?>
<script>
$(document).ready(function() {
  $('#successModal').modal('show');
});
</script>
<?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
<?php endif; ?>


<div class="container-fluid">
  <h1 class="h3 mb-0 text-gray-800 ml-2">
    Kelola Kategori Tiket
  </h1>
  <div class="card-body">


    <a href="#addAdminModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm float-right ml-10"
      data-toggle="modal" data-target="#addAdminModal"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Stok
      Tiket</a>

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
                <input type="text" name="jenis_tiket" class="form-control" placeholder="Masukkan Jenis Tiket" required>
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
          <i class="fas fa-check-circle text-success" id="modalIcon"></i>
          <h4 class="mt-3" id="modalMessage"></h4>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <?php if (isset($_SESSION['success_add']) || isset($_SESSION['success_update']) || isset($_SESSION['success_delete'])): ?>
  <script>
  $(document).ready(function() {
    var message = '';
    var iconClass = 'fas fa-check-circle text-success'; // Default success icon

    // Cek apakah ada session sukses
    <?php if (isset($_SESSION['success_add'])): ?>
    message = '<?php echo $_SESSION['success_add']; ?>';
    iconClass = 'fas fa-check-circle text-success'; // Success icon
    <?php unset($_SESSION['success_add']); ?>
    <?php elseif (isset($_SESSION['success_update'])): ?>
    message = '<?php echo $_SESSION['success_update']; ?>';
    iconClass = 'fas fa-sync-alt text-info'; // Update icon
    <?php unset($_SESSION['success_update']); ?>
    <?php elseif (isset($_SESSION['success_delete'])): ?>
    message = '<?php echo $_SESSION['success_delete']; ?>';
    iconClass = 'fas fa-trash-alt text-danger'; // Delete icon
    <?php unset($_SESSION['success_delete']); ?>
    <?php endif; ?>

    // Update ikon dan pesan
    $('#modalMessage').text(message);
    $('#modalIcon').attr('class', iconClass);

    // Tampilkan modal dengan animasi
    $('#successModal').modal({
      backdrop: 'static', // Tidak bisa klik di luar modal
      keyboard: false // Tidak bisa menutup dengan tombol ESC
    }).modal('show');

    // Animasi untuk ikon (SweetAlert-like)
    $('#modalIcon').addClass('animate__animated animate__zoomIn'); // Zoom-in animasi
  });
  </script>
  <?php endif; ?>

  <!-- Tambahkan CSS Animasi -->
  <style>
  /* Menambahkan animasi untuk ikon ceklis */
  .animate__zoomIn {
    animation: zoomIn 0.6s ease-out;
  }

  /* Animasi zoom-in untuk ikon ceklis */
  @keyframes zoomIn {
    0% {
      transform: scale(0);
      opacity: 0;
    }

    50% {
      transform: scale(1.1);
      opacity: 1;
    }

    100% {
      transform: scale(1);
      opacity: 1;
    }
  }

  /* Ukuran ikon lebih besar */
  #modalIcon {
    font-size: 60px;
    /* Bisa diubah sesuai ukuran yang diinginkan */
  }
  </style>






  <div class="table-responsive mt-3">
    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
      <thead>
        <tr>
          <th>No</th>
          <th>Jenis Tiket</th>
          <th>Stok Tiket</th>
          <th>Jumlah Terjual</th>
          <th>Harga Tiket</th>
          <th>Tanggal Acara</th>
          <th>Waktu Acara</th>
          <th>Deskripsi</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
      // Query pertama untuk menampilkan data tiket
      $query1 = "SELECT * FROM tbl_tiket";
      $query_run1 = mysqli_query($con, $query1);

      $no = 1; // Initialize the counter variable outside the loop

      while ($row = mysqli_fetch_assoc($query_run1)) {
          // Menyimpan id_tiket untuk query kedua
          $id_tiket = $row['id_tiket'];

          // Query kedua untuk menghitung total tiket terjual
          $query2 = "SELECT SUM(jumlah_tiket) AS total_terjual FROM tbl_transaksi WHERE id_tiket = '$id_tiket' GROUP BY id_tiket";
          $query_run2 = mysqli_query($con, $query2);
          $total_terjual = 0;
          if (mysqli_num_rows($query_run2) > 0) {
              $row2 = mysqli_fetch_assoc($query_run2);
              $total_terjual = $row2['total_terjual'];
          }

          // Menampilkan data
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row['jenis_tiket']; ?></td>
          <td><?= $row['stok_tiket']; ?></td>
          <td><?= $total_terjual; ?></td>
          <td>Rp<?= number_format($row['harga_tiket'], 0, ',', '.'); ?></td>
          <td><?= $row['tanggal_acara']; ?></td>
          <td><?= $row['waktu_acara']; ?></td>
          <td><?= $row['deskripsi']; ?></td>
          <td>
            <!-- Edit Button -->
            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editModal"
              onclick="editTicket(<?= $row['id_tiket']; ?>)">
              <i class="fas fa-edit"></i> <!-- Edit Icon -->
            </button>
            <!-- Delete Button with Icon and Confirmation Modal -->
            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
              onclick="setDeleteId(<?= $row['id_tiket']; ?>)">
              <i class="fas fa-trash"></i> <!-- Delete Icon -->
            </button>
          </td>
        </tr>
        <?php 
      }
      if (mysqli_num_rows($query_run1) == 0) {
          echo "<tr><td colspan='9' class='text-center'>No Record Found</td></tr>"; // Menyesuaikan jumlah kolom
      }
?>

      </tbody>
    </table>
  </div>



  <!-- Modal Edit -->
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Tiket</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="editTicketForm" action="code.php" method="POST">
            <input type="hidden" id="edit_tiket_id" name="edit_tiket_id">
            <div class="form-group">
              <label for="edit_jenis_tiket">Jenis Tiket</label>
              <input type="text" class="form-control" id="edit_jenis_tiket" name="edit_jenis_tiket" required>
            </div>
            <div class="form-group">
              <label for="edit_stok_tiket">Stok Tiket</label>
              <input type="number" class="form-control" id="edit_stok_tiket" name="edit_stok_tiket" required>
            </div>
            <div class="form-group">
              <label for="edit_jumlah_tiket">Jumlah Terjual</label>
              <input type="number" class="form-control" id="edit_jumlah_tiket" name="edit_jumlah_tiket" required>
            </div>
            <div class="form-group">
              <label for="edit_harga_tiket">Harga Tiket</label>
              <input type="number" class="form-control" id="edit_harga_tiket" name="edit_harga_tiket" required>
            </div>
            <div class="form-group">
              <label for="edit_tanggal_acara">Tanggal Acara</label>
              <input type="date" class="form-control" id="edit_tanggal_acara" name="edit_tanggal_acara" required>
            </div>
            <div class="form-group">
              <label for="edit_waktu_acara">Waktu Acara</label>
              <input type="time" class="form-control" id="edit_waktu_acara" name="edit_waktu_acara" required>
            </div>
            <div class="form-group">
              <label for="edit_deskripsi">Deskripsi</label>
              <textarea class="form-control" id="edit_deskripsi" name="edit_deskripsi" rows="3" required></textarea>
            </div>
            <button type="submit" name="update_ticket" class="btn btn-primary">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- End Modal Edit -->

  <!-- Modal Delete Confirmation -->
  <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Penghapusan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          Apakah Anda yakin ingin menghapus tiket ini?
        </div>
        <div class="modal-footer">
          <form action="code.php" method="POST">
            <input type="hidden" id="delete_tiket_id" name="delete_tiket_id">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" name="delete_ticket" class="btn btn-danger">Yes, Hapus</button>
          </form>

        </div>
      </div>
    </div>
  </div>
  <!-- End Modal Delete Confirmation -->

  <script>
  // Function to handle ticket edit modal population
  function editTicket(id_tiket) {
    // AJAX request to get ticket data based on id_tiket
    $.ajax({
      url: 'code.php',
      type: 'POST',
      data: {
        id_tiket: id_tiket
      },
      success: function(response) {
        const data = JSON.parse(response);
        if (data.success) {
          // Populate the form with the ticket data
          $('#edit_tiket_id').val(data.data.id_tiket);
          $('#edit_jenis_tiket').val(data.data.jenis_tiket);
          $('#edit_stok_tiket').val(data.data.stok_tiket);
          $('#edit_jumlah_tiket').val(data.data.jumlah_tiket);
          $('#edit_harga_tiket').val(data.data.harga_tiket);
          $('#edit_tanggal_acara').val(data.data.tanggal_acara);
          $('#edit_waktu_acara').val(data.data.waktu_acara);
          $('#edit_deskripsi').val(data.data.deskripsi);
          $('#editModal').modal('show');
        } else {
          alert('Failed to load ticket data');
        }
      },
      error: function() {
        alert('Something went wrong. Please try again.');
      }
    });
  }

  function setDeleteId(id_tiket) {
    // Menetapkan nilai id_tiket ke input hidden di dalam form modal
    $('#delete_tiket_id').val(id_tiket);
  }
  </script>

  <?php include('includes/footer.php'); ?>
  <?php include('includes/scripts.php'); ?>