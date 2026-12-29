<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();
$hasil = $stmt->get_result();

function highlight_keyword(string $text, string $keyword): string {
    $escaped = htmlspecialchars($text);
    if ($keyword === '') {
        return $escaped;
    }
    $pattern = '/' . preg_quote(htmlspecialchars($keyword), '/') . '/i';
    return preg_replace($pattern, '<mark class="bg-warning px-1 rounded">$0</mark>', $escaped) ?? $escaped;
}

$no = 1;
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $judulHl = highlight_keyword($row["judul"], $keyword);
        $tanggalHl = highlight_keyword($row["tanggal"], $keyword);
        $usernameHl = highlight_keyword($row["username"], $keyword);
        $isiHl = nl2br(highlight_keyword($row["isi"], $keyword));

        $judulAttr = htmlspecialchars($row["judul"]);
        $isiAttr = htmlspecialchars($row["isi"]);
        $gambarFile = basename($row["gambar"]);
        $gambarAttr = htmlspecialchars($gambarFile);
?>
<tr>
  <td class="ps-3 fw-semibold"><?= $no++ ?></td>
  <td>
    <strong class="text-dark d-block"><?= $judulHl ?></strong>
    <small class="text-muted d-block">pada : <?= $tanggalHl ?></small>
    <small class="text-muted d-block">oleh : <?= $usernameHl ?></small>
  </td>
  <td class="text-secondary"><?= $isiHl ?></td>
  <td>
    <?php if ($gambarFile !== '' && file_exists('img/' . $gambarFile)) { ?>
      <img src="img/<?= $gambarAttr ?>" class="img-thumbnail rounded-3" style="max-height: 85px; object-fit: cover;" alt="Gambar Artikel">
    <?php } else { ?>
      <span class="badge text-bg-light border text-muted">-</span>
    <?php } ?>
  </td>
  <td class="pe-3 text-center text-nowrap">
    <a href="#" title="Edit" class="badge rounded-pill text-bg-success p-2 me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= (int)$row["id"] ?>">
      <i class="bi bi-pencil"></i>
    </a>
    <a href="#" title="Hapus" class="badge rounded-pill text-bg-danger p-2" data-bs-toggle="modal" data-bs-target="#modalHapus<?= (int)$row["id"] ?>">
      <i class="bi bi-x-circle"></i>
    </a>

    <!-- Modal Edit -->
    <div class="modal fade text-start" id="modalEdit<?= (int)$row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header bg-success-subtle">
            <h1 class="modal-title fs-5 fw-bold">Edit Article</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label fw-semibold">Judul</label>
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <input type="hidden" name="gambar_lama" value="<?= $gambarAttr ?>">
                <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= $judulAttr ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Isi</label>
                <textarea class="form-control" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required><?= $isiAttr ?></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Ganti Gambar</label>
                <input type="file" class="form-control" name="gambar">
              </div>
              <?php if ($gambarFile !== '' && file_exists('img/' . $gambarFile)) { ?>
              <div class="mb-3">
                <label class="form-label fw-semibold d-block">Gambar Lama</label>
                <img src="img/<?= $gambarAttr ?>" class="img-thumbnail rounded-3" style="max-height: 110px;" alt="Gambar Lama">
              </div>
              <?php } ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Close</button>
              <input type="submit" value="simpan" name="simpan" class="btn btn-danger rounded-3 px-4">
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade text-start" id="modalHapus<?= (int)$row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header bg-success-subtle">
            <h1 class="modal-title fs-5 fw-bold">Konfirmasi Hapus Article</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="post" action="">
            <div class="modal-body">
              <p class="mb-0">Yakin akan menghapus artikel "<strong><?= $judulAttr ?></strong>"?</p>
              <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
              <input type="hidden" name="gambar" value="<?= $gambarAttr ?>">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
              <input type="submit" value="hapus" name="hapus" class="btn btn-danger rounded-3 px-4">
            </div>
          </form>
        </div>
      </div>
    </div>
  </td>
</tr>
<?php
    }
} else {
?>
<tr>
  <td colspan="5" class="text-center py-4 text-muted">Belum ada data artikel.</td>
</tr>
<?php
}
$stmt->close();
?>