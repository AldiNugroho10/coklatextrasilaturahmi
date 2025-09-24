const swiper = new Swiper('.swiper', {
  loop: false, // Nonaktifkan perulangan
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
  breakpoints: {
    0: { // Mobile
      slidesPerView: 1,
      spaceBetween: 10,
    },
    768: { // Tablet
      slidesPerView: 2,
      spaceBetween: 15,
    },
    1024: { // Desktop
      slidesPerView: 3,
      spaceBetween: 20,
    },
  },
});

// Event listener untuk menyembunyikan tombol next di slide terakhir
swiper.on('slideChange', function () {
  const nextButton = document.querySelector('.swiper-button-next');
  const prevButton = document.querySelector('.swiper-button-prev');

  if (swiper.isEnd) {
    nextButton.style.display = 'none'; // Sembunyikan tombol next
  } else {
    nextButton.style.display = 'block'; // Tampilkan tombol next jika bukan slide terakhir
  }

  if (swiper.isBeginning) {
    prevButton.style.display = 'none'; // Sembunyikan tombol prev di slide pertama
  } else {
    prevButton.style.display = 'block'; // Tampilkan tombol prev jika bukan slide pertama
  }
});

// Inisialisasi: Sembunyikan tombol prev jika di slide pertama
if (swiper.isBeginning) {
  document.querySelector('.swiper-button-prev').style.display = 'none';
}
