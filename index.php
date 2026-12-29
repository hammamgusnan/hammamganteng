<?php
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Rumah Hammam</title>
    <link rel="icon" href="img/RumahHammam-removebg-preview.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top bg-success-subtle">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Rumah Hammam</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#aboutme">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-danger fw-bold" href="login.php">Login</a>
            </li>
            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <button id="darkBtn" type="button" class="btn btn-dark" title="Dark Mode">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button id="lightBtn" type="button" class="btn btn-danger" title="Light Mode">
                <i class="bi bi-sun-fill"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-success-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between text-center text-sm-start">
          <img
            src="img/RumahHammam-removebg-preview.png"
            class="img-fluid"
            width="280"
            alt="Logo Rumah Hammam"
          />
          <div>
            <h1 class="fw-bold">Relaksasi &amp; Perawatan Tubuh di Rumah Hammam</h1>
            <h4>Layanan spa, perawatan hangat, dan informasi layanan harian kami.</h4>
            <span id="tanggal"></span> &bull; <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $hasil = false;
          try {
              $sql = "SELECT * FROM article ORDER BY tanggal DESC";
              $hasil = $conn->query($sql);
          } catch (mysqli_sql_exception $e) {
              $hasil = false;
          }

          if ($hasil && $hasil->num_rows > 0) {
            while ($row = $hasil->fetch_assoc()) {
              $gambarFile = basename($row['gambar'] ?? '');
          ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <?php if ($gambarFile !== '' && file_exists('img/' . $gambarFile)) { ?>
              <img
                src="img/<?= htmlspecialchars($gambarFile) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($row['judul']) ?>"
                style="height: 200px; object-fit: cover;"
              />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($row['judul']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= htmlspecialchars($row['tanggal']) ?></small>
              </div>
            </div>
          </div>
          <?php
            }
          } else {
            echo '<div class="col-12 text-muted">Belum ada artikel.</div>';
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-4">Schedule</h1>
        <div class="row g-3 justify-content-center">
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Senin - Rabu</h5>
                <p class="card-text text-secondary small">
                  Sesi perawatan hangat, scrub tubuh, dan relaksasi sesuai jadwal reservasi.
                </p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Kamis - Jumat</h5>
                <p class="card-text text-secondary small">
                  Perawatan rutin ruangan, sterilisasi perlengkapan, dan pelayanan tamu.
                </p>
              </div>
            </div>
          </div>
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border">
              <div class="card-body text-center p-3">
                <h5 class="card-title text-danger fw-bold mb-3">Sabtu - Minggu</h5>
                <p class="card-text text-secondary small">
                  Layanan akhir pekan penuh untuk perawatan pribadi maupun paket pasangan.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="aboutme" class="p-5 bg-success-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 text-center pb-4">About Me</h1>
        <p class="fs-5 text-secondary text-center mx-auto mb-0" style="max-width: 700px;">
          Selamat datang di <strong>Rumah Hammam</strong>. Kami menghadirkan suasana perawatan yang nyaman, bersih, dan menenangkan.
        </p>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer class="text-center p-4 bg-success-subtle">
      <div>Rumah Hammam &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <button id="backToTop" type="button" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none" title="Back to Top">
      <i class="bi bi-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
      function updateTime() {
        const waktu = new Date();
        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth() + 1;
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        document.getElementById("tanggal").innerHTML = tanggal + "/" + bulan + "/" + tahun;
        document.getElementById("jam").innerHTML = jam + ":" + menit + ":" + detik;
      }
      setInterval(updateTime, 1000);
      updateTime();

      const backToTop = document.getElementById("backToTop");
      window.addEventListener("scroll", function () {
        backToTop.classList.toggle("d-none", window.scrollY <= 300);
      });
      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      const darkBtn = document.getElementById("darkBtn");
      const lightBtn = document.getElementById("lightBtn");
      const heroSection = document.getElementById("hero");
      const aboutSection = document.getElementById("aboutme");
      const cards = document.querySelectorAll(".card");

      darkBtn.addEventListener("click", function () {
        document.body.classList.add("bg-dark", "text-white");
        document.body.classList.remove("bg-white", "text-dark");
        [heroSection, aboutSection].forEach((sec) => {
          if (sec) {
            sec.classList.remove("bg-success-subtle");
            sec.classList.add("bg-secondary", "text-white");
          }
        });
        cards.forEach((card) => {
          card.classList.add("bg-dark", "text-white", "border-secondary");
        });
      });

      lightBtn.addEventListener("click", function () {
        document.body.classList.remove("bg-dark", "text-white");
        document.body.classList.add("bg-white", "text-dark");
        [heroSection, aboutSection].forEach((sec) => {
          if (sec) {
            sec.classList.remove("bg-secondary", "text-white");
            sec.classList.add("bg-success-subtle");
          }
        });
        cards.forEach((card) => {
          card.classList.remove("bg-dark", "text-white", "border-secondary");
        });
      });
    </script>
  </body>
</html>
```[cite: 18]