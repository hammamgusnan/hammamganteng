<div class="container px-0">
  <div class="row mb-3 align-items-center g-2">
    <div class="col-md-6">
      <button type="button" class="btn btn-danger rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Article
      </button>
    </div>
    <div class="col-md-6">
      <div class="input-group">
        <input type="text" id="search" class="form-control rounded-start-3" placeholder="Ketikkan minimal 3 karakter untuk pencarian..">
        <span class="input-group-text bg-success-subtle border-danger-subtle text-dark rounded-end-3">
          <i class="bi bi-search"></i>
        </span>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th class="ps-3" style="width: 60px;">No</th>
            <th style="width: 25%;">Judul</th>
            <th style="width: 45%;">Isi</th>
            <th style="width: 140px;">Gambar</th>
            <th class="pe-3 text-center" style="width: 110px;">Aksi</th>
          </tr>
        </thead>
        <tbody id="result"></tbody>
      </table>
    </div>
  </div>

  <!-- Modal Tambah Article -->
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content rounded-4 border-0 shadow">
        <div class="modal-header bg-success-subtle">
          <h1 class="modal-title fs-5 fw-bold">Tambah Article</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" action="" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-semibold">Judul</label>
              <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Isi</label>
              <textarea class="form-control" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Gambar</label>
              <input type="file" class="form-control" name="gambar">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Close</button>
            <input type="submit" value="simpan" name="simpan" class="btn btn-danger rounded-3 px-4">
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function loadData(keyword = '') {
    $.ajax({
      url: "article_search.php",
      type: "POST",
      data: { keyword: keyword },
      success: function(data) {
        $("#result").html(data);
      }
    });
  }

  loadData();

  $("#search").on("keyup", function() {
    const keyword = $(this).val();
    if (keyword.length >= 3 || keyword.length === 0) {
      loadData(keyword);
    }
  });
</script>

<?php
include_once "upload_foto.php";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'] ?? '';

    if ($nama_gambar !== '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . addslashes($cek_upload['message']) . "');
                document.location='admin.php?page=article';
            </script>";
            exit;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $id = (int) $_POST['id'];
        $gambar_lama = basename($_POST['gambar_lama'] ?? '');

        if ($nama_gambar === '') {
            $gambar = $gambar_lama;
        } elseif ($gambar_lama !== '' && file_exists("img/" . $gambar_lama)) {
            unlink("img/" . $gambar_lama);
        }

        $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
        $stmt->close();
    }

    echo "<script>
        alert('" . ($simpan ? "Simpan data sukses" : "Simpan data gagal") . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}

if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = basename($_POST['gambar'] ?? '');

    if ($gambar !== '' && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    echo "<script>
        alert('" . ($hapus ? "Hapus data sukses" : "Hapus data gagal") . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}
?>