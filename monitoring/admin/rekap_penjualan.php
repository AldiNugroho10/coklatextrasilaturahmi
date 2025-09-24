<?php 
if (isset($_SESSION['sslogin'])) {
  header("Location: ./../../auth/logout.php");
  exit;
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
    Rekap Penjualan Tiket
  </h1>
  <div class="card-body">


    <div class="table-responsive mt-3">
      <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Jenis Tiket</th>
            <th>Tanggal Acara</th>
            <th>Waktu Acara</th>
            <th>Harga Tiket</th>
            <th>Jumlah Terjual</th>
            <th>Penghasilan</th>
            <th>Nama Pembeli</th> <!-- Menambahkan kolom Nama Pembeli -->
            <th>Email Pembeli</th>
            <th>Status Pembayaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
        // Query untuk menampilkan data tiket, nama pembeli, dan email pembeli
        $query = "SELECT 
                      t.id_tiket, 
                      tk.jenis_tiket, 
                      tk.tanggal_acara, 
                      tk.waktu_acara, 
                      tk.harga_tiket, 
                      t.jumlah_tiket,
                      t.status,
                      (t.jumlah_tiket * CAST(tk.harga_tiket AS UNSIGNED)) AS penghasilan,
                      u.username, 
                      u.email 
                  FROM tbl_transaksi t
                  JOIN tbl_tiket tk ON t.id_tiket = tk.id_tiket
                  JOIN tbl_user u ON t.id_user = u.id";
        $query_run = mysqli_query($con, $query);

        if (mysqli_num_rows($query_run) > 0) {
            $no = 1; // Inisialisasi variabel no
            foreach ($query_run as $row) { ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['jenis_tiket'] ?></td>
            <td><?= $row['tanggal_acara'] ?></td>
            <td><?= $row['waktu_acara'] ?></td>
            <td><?= number_format($row['harga_tiket'], 0, ',', '.') ?></td>
            <td><?= $row['jumlah_tiket'] ?></td>
            <td><?= number_format($row['penghasilan'], 0, ',', '.') ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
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
          <?php }
        } else {
            echo "<tr><td colspan='10' class='text-center'>No Record Found</td></tr>"; // Menyesuaikan jumlah kolom
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Edit Penjualan Tiket -->
  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Penjualan Tiket</h5>
          <?php
          echo $row["id_tiket"]; // Menampilkan id tiket
          echo $row["jenis_tiket"]; // Menampilkan jenis tiket
          ?>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="code.php" method="POST">
            <input type="hidden" id="edit_tiket_id" name="edit_tiket_id">

            <!-- Jenis Tiket -->
            <div class="form-group">
              <label for="edit_jenis_tiket">Jenis Tiket</label>
              <input type="text" class="form-control" id="edit_jenis_tiket" name="edit_jenis_tiket" required>
            </div>

            <!-- Tanggal Acara -->
            <div class="form-group">
              <label for="edit_tanggal_acara">Tanggal Acara</label>
              <input type="date" class="form-control" id="edit_tanggal_acara" name="edit_tanggal_acara" required>
            </div>

            <!-- Waktu Acara -->
            <div class="form-group">
              <label for="edit_waktu_acara">Waktu Acara</label>
              <input type="time" class="form-control" id="edit_waktu_acara" name="edit_waktu_acara" required>
            </div>

            <!-- Harga Tiket -->
            <div class="form-group">
              <label for="edit_harga_tiket">Harga Tiket</label>
              <input type="number" class="form-control" id="edit_harga_tiket" name="edit_harga_tiket" required>
            </div>

            <!-- Jumlah Tiket Terjual -->
            <div class="form-group">
              <label for="edit_jumlah_tiket">Jumlah Tiket Terjual</label>
              <input type="number" class="form-control" id="edit_jumlah_tiket" name="edit_jumlah_tiket" required>
            </div>

            <!-- Status Pembayaran -->
            <div class="form-group">
              <label for="edit_status">Status Pembayaran</label>
              <select class="form-control" id="edit_status" name="edit_status" required>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" name="edit_penjualan_ticket" class="btn btn-success">Update Penjualan Tiket</button>
          </form>
        </div>
      </div>
    </div>
  </div>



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
            <input type="hidden" id="delete_penjualan_tiket_id" name="delete_penjualan_tiket_id">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" name="delete_penjualan_ticket" class="btn btn-danger">Yes, Hapus</button>
          </form>

        </div>
      </div>
    </div>
  </div>
  <!-- End Modal Delete Confirmation -->

  <script>
  function editTicket(id_tiket) {
    // Cek jika id_tiket terisi
    if (!id_tiket) {
      alert("Ticket ID is missing");
      return;
    }

    console.log("Sending id_tiket:", id_tiket); // Memastikan id_tiket terkirim

    // AJAX request untuk mengirim id_tiket ke server
    $.ajax({
      url: 'code.php',
      type: 'POST',
      data: {
        id_tiket: id_tiket // Mengirim id_tiket dalam data POST
      },
      success: function(response) {
        const data = JSON.parse(response);
        if (data.success) {
          // Populate the form with ticket data
          $('#edit_tiket_id').val(data.data.id_tiket);
          $('#edit_jenis_tiket').val(data.data.jenis_tiket);
          $('#edit_tanggal_acara').val(data.data.tanggal_acara);
          $('#edit_waktu_acara').val(data.data.waktu_acara);
          $('#edit_harga_tiket').val(data.data.harga_tiket);
          $('#edit_jumlah_tiket').val(data.data.jumlah_tiket);
          $('#edit_status').val(data.data.status);
          // Show the modal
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
    document.getElementById('delete_penjualan_tiket_id').value = id_tiket;
  }
  </script>

  <?php include('includes/footer.php'); ?>
  <?php include('includes/scripts.php'); ?>