<nav id="site-nav" class="navbar navbar-fixed-top navbar-custom">
  <div class="container">
    <div class="navbar-header">

      <!-- logo -->
      <div class="site-branding">
        <a class="logo" href="index.html">
          <!-- logo image  -->
          <img src="assets/images/image.png" style="width: 40px; height: 40px; margin-right: 5px;" alt="Logo">
          Silaturahmi Sukaluyu
        </a>
      </div>

      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-items"
        aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>

    </div><!-- /.navbar-header -->

    <div class="collapse navbar-collapse" id="navbar-items">
      <ul class="nav navbar-nav navbar-right">

        <!-- navigation menu -->
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>"><a data-scroll href="#about">Kegiatan</a></li>
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'speakers.php') ? 'active' : '' ?>"><a data-scroll href="#speakers">General Konten</a></li>
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'schedule.php') ? 'active' : '' ?>"><a data-scroll href="#schedule">Jadwal</a></li>
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'faq.php') ? 'active' : '' ?>"><a data-scroll href="#faq">General Layout</a></li>
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'photos.php') ? 'active' : '' ?>"><a data-scroll href="#photos">Foto</a></li>

        <?php if (isset($_SESSION['ssUser'])): ?>
        <li class="cart-icon">
          <a href="<?= BASE_URL ?>views/checkout/">
            <!-- Logo Keranjang (untuk layar besar) -->
            <i class="bi bi-cart cart-icon-large" style="width: 20px; height: 20px; font-size: 20px;"></i>
            <!-- Teks Keranjang (untuk layar kecil) -->
            <span class="cart-text cart-icon-small">Keranjang</span>
            <span id="cart-count"
              class="cart-count <?= isset($_SESSION['cart']) && count($_SESSION['cart']) > 0 ? 'show' : 'hide' ?>">
              <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0' ?>
            </span>
          </a>
        </li>
        <style>
        /* Style untuk menampilkan jumlah barang dalam keranjang */
        .cart-icon {
          position: relative;
          display: inline-block;
        }

        .cart-count {
            width: 20px;
            height: 20px;
            position: absolute;
            top: 7px;
            right: 5px;
            background-color: red;
            color: white;
            border-radius: 80%;
            padding: 2px;
            font-size: 10px;
            text-align: center;
        }

        .cart-count.hide {
          display: none;
        }

        .cart-count.show {
          display: inline-block;
        }

        /* Menyembunyikan ikon keranjang dan menampilkan teks keranjang pada layar kecil */
        .cart-icon .cart-icon-large {
          display: inline-block;
        }

        .cart-icon .cart-text {
          display: none;
        }

        /* Menampilkan teks keranjang pada layar kecil dan menyembunyikan ikon keranjang */
        @media (max-width: 767px) {
          .cart-icon .cart-icon-large {
            display: none;
          }
          .cart-icon .cart-text {
            display: inline-block;
            font-size: 12px;
          }
        }
        </style>

        <!-- Jika sudah login -->
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
            aria-expanded="false">
            Hi, <?= htmlspecialchars($_SESSION['username']) ?> <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a href="<?= BASE_URL ?>views/profil/profile.php">Edit Profile</a></li>
            <li><a href="<?= BASE_URL ?>views/profil/change-password.php">Ubah Password</a></li>
            <li><a href="<?= BASE_URL ?>views/profil/history-pembelian.php">History Pembelian</a></li>
            <li><a href="<?= BASE_URL ?>views/profil/tiket.php">Tiket Saya</a></li>
            <li><a href="<?= BASE_URL ?>auth/logout.php">Logout</a></li>
          </ul>
        </li>
        <?php else: ?>
        <!-- Jika belum login -->
        <li><a href="<?= BASE_URL ?>auth/login.php">Login</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div><!-- /.container -->
</nav>

<script>
  // Mengubah kelas 'active' sesuai dengan scroll posisi
  document.addEventListener("DOMContentLoaded", function() {
    var menuItems = document.querySelectorAll('nav .nav navbar-nav li a'); // Update selector for navigation items
    var sections = document.querySelectorAll('section'); // Make sure each section has an id

    window.addEventListener('scroll', function() {
      var currentScrollPosition = window.scrollY;

      sections.forEach(function(section, index) {
        var sectionTop = section.offsetTop - 50; // Offset for smooth transition
        var sectionBottom = sectionTop + section.offsetHeight;

        if (currentScrollPosition >= sectionTop && currentScrollPosition < sectionBottom) {
          menuItems.forEach(function(item) {
            item.classList.remove('active');
          });
          menuItems[index].classList.add('active');
        }
      });
    });
  });
</script>
