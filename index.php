<?php 
session_start();

// if (isset($_SESSION['sslogin'])) {
    // header("Location: ../index.php");
    // exit;
// }

if ($_SESSION['role'] !== "user") {
  header("Location: ./auth/login.php"); 
  exit;
}


require_once "config.php";
require_once('views/includes/navbar.php');
require_once('views/includes/header.php');

?>


<header id="site-header" class="site-header valign-center">
  <div class="intro">
    <div class="intro-overlay">
      <h2 class="intro-title">KONSER PENYAMBUTAN NANA</h2>
      <p class="intro-text">Coklat Extra Silaturahmi bekerjasama dengan mitra pemuda lame sukaluyu dengan kebersamaan
        dan kekeluargaan. Kegiatan ini diharapkan dapat menumbuhkan rasa erat silaturahmi dengan para COKLAT FRIENDS
        khususnya Karangtaruna yang terlibat, menyuguhkan hiburan, memberikan edukasi kepada masyarakat serta mengangkat
        potensi daerah. Kegiatan ini diselenggarakan secara intimate antara mitra dan coklat extra.</p>
    </div>

  </div>
</header>

<section id="about" class="section about">
  <div class="container">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="section-title">Flow Kegiatan</h3>
        <p>
        <ul class="list-arrow-right">
          <li>Konter activity interaksi dengan Sobat Coklat dan Kepung Kupon dari program masing masing DSO</li>
          <li>Games menarik khas coklat</li>
          <li>KORI HARDCORE</li>
          <li>Bincang kretek & Lelang extra</li>
          <li>Hiburan kreasi local ( Band / kesenian daerah / tari etc )</li>
          <li>Ramah Tamah / jamuan makan malam</li>
          <li>Kegiatan tidak bersifat formal hanya makan malam bersama Duta Coklat , Tamu undangan
            Karang Taruna , Tokoh Masyarakat , Coklat Kita / DSO , disarankan untuk tempat ramah
            tamah tidak jauh dari lokasi event yang dapat ditempuh dengan jalan kaki.</li>
          <li>Talent performance Duta Coklat</li>
          <li>Pemberian simbolis Social Investment oleh DSO</li>
          <li>Awarding Goes to SBCK & Awarding Games coklat</li>
          <li>Pengundian hadiah Kupon Kepung</li>
        </ul>
        </p>
      </div><!-- /.col-sm-6 -->

      <div class="col-sm-6">
        <h3 class="section-title multiple-title">Games EXTRA</h3>
        <p>1. Jepit Cup</p>
        <p>2. Jump Suit Suit</p>
        <p>3. BTS - Bola Tersusun</p>
        <!-- <?php echo $_SESSION['id']; ?> -->

        <!-- Gambar Sejajar -->
        <div class="image-container">
          <img alt="Image 1" class="img-responsive" src="/assets/images/lg.png">
          <img alt="Image 2" class="img-responsive" src="/assets/images/image.png">
        </div>
      </div><!-- /.col-sm-6 -->
    </div><!-- /.row -->
  </div><!-- /.container -->
</section>



<section id="facts" class="section bg-image-1 facts text-center">
  <div class="container">
    <div class="row">
      <div class="col-sm-3">

        <i class="ion-ios-calendar"></i>
        <h3>2025<br>Februari</h3>

      </div>
      <div class="col-sm-3">

        <i class="ion-ios-location"></i>
        <h3>Sukaluyu<br>Karawang</h3>

      </div>
      <?php
// Query untuk menghitung total seluruh stok tiket
$sql = "SELECT SUM(stok_tiket) AS total_stok FROM tbl_tiket";

// Eksekusi query
$result = $koneksi->query($sql);

// Cek apakah query berhasil
if ($result) {
    // Ambil hasil jumlah stok tiket
    $row = $result->fetch_assoc();
    $total_stok = $row['total_stok'];
} else {
    // Jika query gagal
    $total_stok = 0;
    echo "Error: " . $koneksi->error;
}
?>

      <div class="col-sm-3">
        <i class="ion-pricetags"></i>
        <h3><br><?php echo $total_stok; ?> Total Ticket Tersedia</h3>
      </div>




      <div class="col-sm-3">

        <i class="bi bi-controller"></i>
        <h3>08<br>Games</h3>

      </div>
    </div><!-- row -->
  </div><!-- container -->
</section>
<?php
// Query to fetch data from tbl_tiket, excluding tickets with zero stock
$sql = "SELECT id_tiket, stok_tiket, jumlah_tiket, jenis_tiket, tanggal_acara, waktu_acara, deskripsi, harga_tiket 
        FROM tbl_tiket WHERE stok_tiket > 0";  
$result = $koneksi->query($sql);
?>
<section id="slider" class="section registration custom-slider">
  <div class="container">
    <h3 class="section-title">Informasi Harga Tiket</h3>
    <div class="slide-container swiper">
      <div class="swiper-wrapper">
        <?php 
        $ticketsAvailable = false; // Flag to check if any tickets are available

        if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <?php 
              $datetime_acara = strtotime($row['tanggal_acara'] . ' ' . $row['waktu_acara']);
              $datetime_sekarang = strtotime('now'); 
              
              if ($datetime_acara >= $datetime_sekarang):
                $ticketsAvailable = true; // At least one ticket is available
            ?>
            <div class="card swiper-slide">
              <div class="image-content">
                <div class="card-image">
                  <img src="assets/images/lg.png" alt="Sample Image" class="img-fill">
                </div>
              </div>
              <div class="card-content">
                <h2 class="name"><?php echo htmlspecialchars($row['jenis_tiket']); ?></h2>
                <p class="description"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                <p class="description" style="margin-top: -20px;">
                  <?php 
                      $formattedDate = date('d F Y', strtotime($row['tanggal_acara'])); 
                      echo htmlspecialchars($formattedDate); 
                    ?>
                </p>
                <button class="button">
                  <a href="views/tiket-detail.php?id=<?php echo $row['id_tiket']; ?>"
                    style="text-decoration: none; color: inherit;">Read More</a>
                </button>
              </div>
            </div>
            <?php endif; ?>
          <?php endwhile; ?>
        <?php endif; ?>
        
        <?php if (!$ticketsAvailable): // Display message if no tickets are available ?>
          <p class="no-data centered-text">Tidak ada tiket yang tersedia.</p>
        <?php endif; ?>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<?php
// Data rundown
$rundown = [
  // Data sebelumnya
  ['time' => '12:00 - 13:30 WIB', 'event' => 'Sound Check Duta Coklat'],
  ['time' => '13:30 - 14:00 WIB', 'event' => 'Clear Area'],
  ['time' => '14:00 - 14:20 WIB', 'event' => 'Penampilan Seni Daerah'],
  ['time' => '14:20 - 14:30 WIB', 'event' => 'MC Opening'],
  ['time' => '14:30 - 14:40 WIB', 'event' => 'MC Invite Duta Coklat'],
  ['time' => '14:40 - 16:30 WIB', 'event' => 'Games Coklat 1 – 3 (Bisa Insert Final Goes to SBCK)'],
  ['time' => '16:30 – 17:30 WIB', 'event' => 'Visit Booth UMKM Bersama Duta Coklat'],
  ['time' => '16:30 – 17:30 WIB', 'event' => 'Bincang Kretek & Lelang Extra Bersama Duta Coklat'],
  ['time' => '17:30 – 18:30 WIB', 'event' => 'Break Magrib'],
  ['time' => '17:30 – 18:30 WIB', 'event' => 'Ramah Tamah (Makan malam Bersama)'],
  ['time' => '18:30 – 19:00 WIB', 'event' => 'Pengundian Kupon Kepung Sesi 1'],
  ['time' => '18:30 – 19:00 WIB', 'event' => 'Awarding Goes to SBCK & Games Coklat'],
  ['time' => '19:30 - 19:35 WIB', 'event' => 'Bumper Opening'],
  ['time' => '19:35 - 19:40 WIB', 'event' => 'MC Opening Malam'],
  ['time' => '19:40 - 20:10 WIB', 'event' => 'Penampilan Band Local 1'],
  ['time' => '20:10 - 20:20 WIB', 'event' => 'Simbolis Penyerahan Sosial Investment'],
  ['time' => '20:20 - 20:40 WIB', 'event' => 'Penampilan Band Local 2'],
  ['time' => '20:40 - 21:10 WIB', 'event' => 'Bincang Kretek & Lelang Extra Bersama Duta Coklat'],
  ['time' => '21:10 - 22:00 WIB', 'event' => 'Perform Duta Coklat'],
  ['time' => '22:00 - 22:15 WIB', 'event' => 'Pengundian Kupon Kepung Sesi 2'],
  ['time' => '22:15 - 22:20 WIB', 'event' => 'Closing (Insert Audio Jingle DC)']
];

?>

<section id="schedule" class="section schedule">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h3 class="section-title">General Rundown</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
          <thead style="background-color: orange; color: black;">
            <tr>
              <th style="border: 1px solid black; padding: 10px; background-color: orange; text-align: center;">No</th>
              <th style="border: 1px solid black; padding: 10px; background-color: orange; text-align: center;">Waktu</th>
              <th style="border: 1px solid black; padding: 10px; background-color: orange; text-align: center;">Acara</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rundown as $index => $item): ?>
            <tr>
              <td style="border: 1px solid black; padding: 10px; background-color: white; text-align: center;">
                <?= $index + 1; ?>
              </td>
              <td style="border: 1px solid black; padding: 10px; background-color: white; text-align: center;">
                <?= htmlspecialchars($item['time']); ?>
              </td>
              <td style="border: 1px solid black; padding: 10px; background-color: white;">
                <?= htmlspecialchars($item['event']); ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>




<section id="faq" class="section faq">
  <div class="container">
    <h3 class="section-title">General Layout</h3>
    <div class="row">
      <ul class="grid">
        <li class="grid-item grid-item-sm-6">
          <img alt="" class="img-responsive center-block" src="assets/images/layout.jpg">
        </li>
        <li class="grid-item grid-item-sm-6">
          <img alt="" class="img-responsive center-block" src="assets/images/layout2.jpg">
        </li>
      </ul>
    </div>
  </div>
</section>

<section id="photos" class="section photos">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h3 class="section-title">Photos</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <ul class="grid">

          <li class="grid-item grid-item-sm-6">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok1.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive " src="assets/images/coklat/cok2.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive" src="assets/images/coklat/cok7.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok5.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok6.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok7.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok8.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok2.jpg">
          </li>

          <li class="grid-item grid-item-sm-3">
            <img alt="" class="img-responsive center-block" src="assets/images/coklat/cok1.jpg">
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section id="location" class="section location">
  <div class="container">
    <div class="row">
      <div class="col-sm-3">
        <h3 class="section-title">Lokasi Event</h3>
        <address>
          <p>Lap. Tanah Merah <br> Kp Lame<br> Desa Sukaluyu<br> Telukjambe timur</p>
        </address>
      </div>
      <div class="col-sm-9">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31722.875635957436!2d107.2822149!3d-6.34748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699df308659f57%3A0x5f724304e7afb653!2sSukaluyu%2C%20Telukjambe%20Timur%2C%20Karawang%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1733984982611!5m2!1sid!2sid"
          width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<?php include 'views/includes/footer.php'; ?>