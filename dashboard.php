<?php
$jumlah_article = 0;

try {
    if (isset($conn) && $conn instanceof mysqli) {
        $hasil1 = $conn->query("SELECT id FROM article");
        if ($hasil1) {
            $jumlah_article = $hasil1->num_rows;
        }
    }
} catch (mysqli_sql_exception $e) {
    $jumlah_article = 0;
}
?>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title mb-0"><i class="bi bi-newspaper"></i> Article</h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_article; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="p-3">
                        <h5 class="card-title mb-0"><i class="bi bi-camera"></i> Gallery</h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>