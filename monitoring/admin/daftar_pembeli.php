<?php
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

  <div class="card-body">

    <h1 class="h3 mb-0 text-gray-800 ml-2">
      Daftar Pembeli
    </h1>

    <div class="table-responsive mt-3">
      <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Jenis Tiket</th>
            <th>Jumlah Terjual</th>
            <th>Tanggal Transaksi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
        // Query to fetch buyer details by joining tbl_transaksi, tbl_user, and tbl_tiket
        $query = "
            SELECT tbl_transaksi.id_transaksi, tbl_user.username, tbl_user.email, tbl_tiket.jenis_tiket, tbl_transaksi.jumlah_tiket, tbl_transaksi.tanggal_transaksi
            FROM tbl_transaksi
            JOIN tbl_user ON tbl_transaksi.id_user = tbl_user.id
            JOIN tbl_tiket ON tbl_transaksi.id_tiket = tbl_tiket.id_tiket
        ";

        $query_run = mysqli_query($con, $query);

        if (mysqli_num_rows($query_run) > 0) {
            foreach ($query_run as $row) {
        ?>
          <tr>
            <td><?= $row['username']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['jenis_tiket']; ?></td>
            <td><?= $row['jumlah_tiket']; ?></td>
            <td><?= $row['tanggal_transaksi']; ?></td>
            <td>
              <!-- Optional Actions (Edit/Delete) -->
              <!-- <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editModal"
                onclick="editTransaction(<?= $row['id_transaksi']; ?>)">
                <i class="fas fa-edit"></i> 
              </button> -->
              <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal"
                onclick="setDeleteId(<?= $row['id_transaksi']; ?>)">
                <i class="fas fa-trash"></i>
              </button>
            </td>
          </tr>
          <?php 
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>No Records Found</td></tr>"; // Adjust column count to match the table
        }
        ?>
        </tbody>
      </table>

    </div>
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
              <select class="form-control" id="edit_jenis_tiket" name="edit_jenis_tiket" required>
                <option value="presale">Pre - Sale</option>
                <option value="vip">VIP</option>
                <option value="reguler">Reguler</option>
              </select>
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
  function editTransaction(id_transaksi) {
    // AJAX request to get transaction data based on id_transaksi
    $.ajax({
      url: 'fetch_transaction.php', // Replace with your PHP file for fetching transaction data
      type: 'GET',
      data: {
        id_transaksi: id_transaksi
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

  // Function to set the delete ID for deletion
  function setDeleteId(id_transaksi) {
    $('#delete_tiket_id').val(id_transaksi);
  }
  </script>

  <?php include('includes/footer.php'); ?>
  <?php include('includes/scripts.php'); ?>
