<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Buku Lanjutan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        mark {
            background-color: #fff3cd;
            padding: 0 2px;
            border-radius: 2px;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-light">
 
<?php
// ============================================================
//  DATA BUKU (minimal 10 sesuai instruksi tugas)
// ============================================================
$buku_list = [
    [
        "kode"      => "BK-001",
        "judul"     => "Pemrograman PHP untuk Pemula",
        "kategori"  => "Programming",
        "pengarang" => "Budi Raharjo",
        "penerbit"  => "Informatika",
        "tahun"     => 2023,
        "harga"     => 75000,
        "stok"      => 10
    ],
    [
        "kode"      => "BK-002",
        "judul"     => "Mastering MySQL Database",
        "kategori"  => "Database",
        "pengarang" => "Andi Nugroho",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2022,
        "harga"     => 95000,
        "stok"      => 5
    ],
    [
        "kode"      => "BK-003",
        "judul"     => "Laravel Framework Advanced",
        "kategori"  => "Programming",
        "pengarang" => "Siti Aminah",
        "penerbit"  => "Informatika",
        "tahun"     => 2024,
        "harga"     => 125000,
        "stok"      => 8
    ],
    [
        "kode"      => "BK-004",
        "judul"     => "Web Design Principles",
        "kategori"  => "Web Design",
        "pengarang" => "Dedi Santoso",
        "penerbit"  => "Andi",
        "tahun"     => 2023,
        "harga"     => 85000,
        "stok"      => 15
    ],
    [
        "kode"      => "BK-005",
        "judul"     => "Network Security Fundamentals",
        "kategori"  => "Networking",
        "pengarang" => "Rina Wijaya",
        "penerbit"  => "Erlangga",
        "tahun"     => 2023,
        "harga"     => 110000,
        "stok"      => 3
    ],
    [
        "kode"      => "BK-006",
        "judul"     => "PHP Web Services",
        "kategori"  => "Programming",
        "pengarang" => "Budi Raharjo",
        "penerbit"  => "Informatika",
        "tahun"     => 2024,
        "harga"     => 90000,
        "stok"      => 12
    ],
    [
        "kode"      => "BK-007",
        "judul"     => "PostgreSQL Advanced",
        "kategori"  => "Database",
        "pengarang" => "Ahmad Yani",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2024,
        "harga"     => 115000,
        "stok"      => 7
    ],
    [
        "kode"      => "BK-008",
        "judul"     => "JavaScript Modern",
        "kategori"  => "Programming",
        "pengarang" => "Siti Aminah",
        "penerbit"  => "Informatika",
        "tahun"     => 2023,
        "harga"     => 80000,
        "stok"      => 0
    ],
    [
        "kode"      => "BK-009",
        "judul"     => "UI/UX Design Handbook",
        "kategori"  => "Web Design",
        "pengarang" => "Dewi Kusuma",
        "penerbit"  => "Andi",
        "tahun"     => 2022,
        "harga"     => 98000,
        "stok"      => 0
    ],
    [
        "kode"      => "BK-010",
        "judul"     => "Cisco Networking Essentials",
        "kategori"  => "Networking",
        "pengarang" => "Hendra Wijaya",
        "penerbit"  => "Erlangga",
        "tahun"     => 2021,
        "harga"     => 135000,
        "stok"      => 4
    ],
    [
        "kode"      => "BK-011",
        "judul"     => "Python untuk Data Science",
        "kategori"  => "Programming",
        "pengarang" => "Rudi Hartono",
        "penerbit"  => "Informatika",
        "tahun"     => 2024,
        "harga"     => 145000,
        "stok"      => 6
    ],
    [
        "kode"      => "BK-012",
        "judul"     => "MongoDB NoSQL Database",
        "kategori"  => "Database",
        "pengarang" => "Andi Nugroho",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2023,
        "harga"     => 88000,
        "stok"      => 9
    ],
];
 
// ============================================================
//  FUNGSI HELPER
// ============================================================
 
/**
 * Highlight keyword dalam teks dengan tag <mark>
 */
function highlight($text, $keyword) {
    if (empty($keyword)) return $text;
    return preg_replace(
        '/(' . preg_quote($keyword, '/') . ')/i',
        '<mark>$1</mark>',
        $text
    );
}
 
/**
 * Buat query string URL dengan parameter tambahan/override
 * Berguna untuk pagination agar filter tetap terbawa
 */
function build_url($params_override = []) {
    $params = $_GET;
    foreach ($params_override as $key => $val) {
        $params[$key] = $val;
    }
    return '?' . http_build_query($params);
}
 
// ============================================================
//  AMBIL PARAMETER GET & SANITASI
// ============================================================
$keyword   = isset($_GET['keyword'])   ? trim(htmlspecialchars($_GET['keyword']))   : '';
$kategori  = isset($_GET['kategori'])  ? trim(htmlspecialchars($_GET['kategori']))  : '';
$min_harga = isset($_GET['min_harga']) ? trim($_GET['min_harga'])                   : '';
$max_harga = isset($_GET['max_harga']) ? trim($_GET['max_harga'])                   : '';
$tahun     = isset($_GET['tahun'])     ? trim($_GET['tahun'])                       : '';
$status    = isset($_GET['status'])    ? trim($_GET['status'])                      : 'semua';
$sort      = isset($_GET['sort'])      ? trim($_GET['sort'])                        : 'judul';
$page      = isset($_GET['page'])      ? max(1, (int)$_GET['page'])                 : 1;
 
// ============================================================
//  VALIDASI PARAMETER
// ============================================================
$errors     = [];
$is_search  = isset($_GET['keyword'])
           || isset($_GET['kategori'])
           || isset($_GET['min_harga'])
           || isset($_GET['max_harga'])
           || isset($_GET['tahun'])
           || isset($_GET['status']);
 
if ($is_search) {
    // Validasi range harga
    if ($min_harga !== '' && $max_harga !== '') {
        if (!is_numeric($min_harga) || !is_numeric($max_harga)) {
            $errors[] = "Harga minimum dan maksimum harus berupa angka.";
        } elseif ((int)$min_harga > (int)$max_harga) {
            $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum.";
        }
    }
 
    // Validasi tahun
    if ($tahun !== '') {
        if (!is_numeric($tahun)) {
            $errors[] = "Tahun harus berupa angka.";
        } elseif ((int)$tahun < 1900 || (int)$tahun > (int)date('Y')) {
            $errors[] = "Tahun harus antara 1900 hingga " . date('Y') . ".";
        }
    }
 
    // Validasi status
    $valid_status = ['semua', 'tersedia', 'habis'];
    if (!in_array($status, $valid_status)) {
        $status = 'semua';
    }
 
    // Validasi sort
    $valid_sort = ['judul', 'harga', 'tahun'];
    if (!in_array($sort, $valid_sort)) {
        $sort = 'judul';
    }
}
 
// ============================================================
//  FILTER DATA
// ============================================================
$hasil = [];
 
if ($is_search && count($errors) === 0) {
    foreach ($buku_list as $buku) {
        $match = true;
 
        // --- Filter keyword (judul ATAU pengarang) ---
        if (!empty($keyword)) {
            $cek_judul     = stripos($buku['judul'],     $keyword) !== false;
            $cek_pengarang = stripos($buku['pengarang'], $keyword) !== false;
            if (!$cek_judul && !$cek_pengarang) {
                $match = false;
            }
        }
 
        // --- Filter kategori ---
        if (!empty($kategori) && $buku['kategori'] !== $kategori) {
            $match = false;
        }
 
        // --- Filter harga minimum ---
        if ($min_harga !== '' && is_numeric($min_harga) && $buku['harga'] < (int)$min_harga) {
            $match = false;
        }
 
        // --- Filter harga maksimum ---
        if ($max_harga !== '' && is_numeric($max_harga) && $buku['harga'] > (int)$max_harga) {
            $match = false;
        }
 
        // --- Filter tahun terbit ---
        if ($tahun !== '' && is_numeric($tahun) && $buku['tahun'] != (int)$tahun) {
            $match = false;
        }
 
        // --- Filter status stok ---
        if ($status === 'tersedia' && $buku['stok'] <= 0) {
            $match = false;
        }
        if ($status === 'habis' && $buku['stok'] > 0) {
            $match = false;
        }
 
        if ($match) {
            $hasil[] = $buku;
        }
    }
 
    // --------------------------------------------------------
    //  SORTING
    // --------------------------------------------------------
    usort($hasil, function ($a, $b) use ($sort) {
        if ($sort === 'harga') {
            return $a['harga'] - $b['harga']; // ascending
        }
        if ($sort === 'tahun') {
            return $b['tahun'] - $a['tahun']; // descending (terbaru dulu)
        }
        // default: judul A–Z
        return strcmp($a['judul'], $b['judul']);
    });
}
 
// ============================================================
//  PAGINATION
// ============================================================
$per_page   = 5;
$total_item = count($hasil);
$total_page = ($total_item > 0) ? (int)ceil($total_item / $per_page) : 1;
$page       = min($page, $total_page); // jangan melebihi total page
$offset     = ($page - 1) * $per_page;
$data_page  = array_slice($hasil, $offset, $per_page);
?>
 
<!-- ============================================================
     NAVBAR
============================================================ -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="search_advanced.php">
            <i class="bi bi-book"></i> Perpustakaan Digital
        </a>
    </div>
</nav>
 
<div class="container mt-4 mb-5">
 
    <h2 class="fw-bold mb-1">
        <i class="bi bi-search text-primary"></i> Pencarian Buku Lanjutan
    </h2>
    <p class="text-muted mb-4">Gunakan filter di bawah untuk menemukan buku yang Anda cari.</p>
 
    <!-- ========================================================
         ERROR VALIDASI
    ======================================================== -->
    <?php if (count($errors) > 0): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <h6 class="alert-heading">
            <i class="bi bi-exclamation-triangle-fill"></i> Terdapat kesalahan pada filter:
        </h6>
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
 
    <!-- ========================================================
         FORM PENCARIAN (GET method — URL bookmarkable)
    ======================================================== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-funnel-fill"></i> Filter Pencarian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="">
 
                <div class="row g-3">
 
                    <!-- Keyword -->
                    <div class="col-md-6">
                        <label for="keyword" class="form-label fw-semibold">
                            <i class="bi bi-search"></i> Kata Kunci
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="keyword"
                            name="keyword"
                            value="<?php echo $keyword; ?>"
                            placeholder="Cari judul atau pengarang..."
                        >
                        <small class="text-muted">Mencari di judul dan nama pengarang.</small>
                    </div>
 
                    <!-- Kategori -->
                    <div class="col-md-6">
                        <label for="kategori" class="form-label fw-semibold">
                            <i class="bi bi-tag"></i> Kategori
                        </label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">-- Semua Kategori --</option>
                            <option value="Programming" <?php echo ($kategori === 'Programming') ? 'selected' : ''; ?>>Programming</option>
                            <option value="Database"    <?php echo ($kategori === 'Database')    ? 'selected' : ''; ?>>Database</option>
                            <option value="Web Design"  <?php echo ($kategori === 'Web Design')  ? 'selected' : ''; ?>>Web Design</option>
                            <option value="Networking"  <?php echo ($kategori === 'Networking')  ? 'selected' : ''; ?>>Networking</option>
                        </select>
                    </div>
 
                    <!-- Harga Min -->
                    <div class="col-md-3">
                        <label for="min_harga" class="form-label fw-semibold">
                            <i class="bi bi-currency-dollar"></i> Harga Minimum (Rp)
                        </label>
                        <input
                            type="number"
                            class="form-control"
                            id="min_harga"
                            name="min_harga"
                            value="<?php echo $min_harga; ?>"
                            min="0"
                            step="5000"
                            placeholder="0"
                        >
                    </div>
 
                    <!-- Harga Max -->
                    <div class="col-md-3">
                        <label for="max_harga" class="form-label fw-semibold">
                            <i class="bi bi-currency-dollar"></i> Harga Maksimum (Rp)
                        </label>
                        <input
                            type="number"
                            class="form-control"
                            id="max_harga"
                            name="max_harga"
                            value="<?php echo $max_harga; ?>"
                            min="0"
                            step="5000"
                            placeholder="200000"
                        >
                    </div>
 
                    <!-- Tahun Terbit -->
                    <div class="col-md-3">
                        <label for="tahun" class="form-label fw-semibold">
                            <i class="bi bi-calendar3"></i> Tahun Terbit
                        </label>
                        <input
                            type="number"
                            class="form-control"
                            id="tahun"
                            name="tahun"
                            value="<?php echo $tahun; ?>"
                            min="1900"
                            max="<?php echo date('Y'); ?>"
                            placeholder="<?php echo date('Y'); ?>"
                        >
                        <small class="text-muted">1900 – <?php echo date('Y'); ?></small>
                    </div>
 
                    <!-- Status Stok -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-box-seam"></i> Status Ketersediaan
                        </label>
                        <div class="mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_semua"
                                    value="semua" <?php echo ($status === 'semua') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status_semua">Semua</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_tersedia"
                                    value="tersedia" <?php echo ($status === 'tersedia') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status_tersedia">
                                    <span class="badge bg-success">Tersedia</span>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_habis"
                                    value="habis" <?php echo ($status === 'habis') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status_habis">
                                    <span class="badge bg-danger">Habis</span>
                                </label>
                            </div>
                        </div>
                    </div>
 
                </div><!-- /.row -->
 
                <!-- Sorting & Tombol -->
                <div class="row g-3 mt-1 align-items-end">
 
                    <!-- Sorting -->
                    <div class="col-md-4">
                        <label for="sort" class="form-label fw-semibold">
                            <i class="bi bi-sort-alpha-down"></i> Urutkan Berdasarkan
                        </label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="judul"  <?php echo ($sort === 'judul')  ? 'selected' : ''; ?>>Judul (A–Z)</option>
                            <option value="harga"  <?php echo ($sort === 'harga')  ? 'selected' : ''; ?>>Harga (Termurah)</option>
                            <option value="tahun"  <?php echo ($sort === 'tahun')  ? 'selected' : ''; ?>>Tahun (Terbaru)</option>
                        </select>
                    </div>
 
                    <!-- Tombol Cari & Reset -->
                    <div class="col-md-8 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari Buku
                        </button>
                        <a href="search_advanced.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                        </a>
                    </div>
 
                </div><!-- /.row -->
 
            </form>
        </div><!-- /.card-body -->
    </div><!-- /.card -->
 
    <!-- ========================================================
         HASIL PENCARIAN
    ======================================================== -->
    <?php if ($is_search && count($errors) === 0): ?>
 
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center
                    <?php echo ($total_item > 0) ? 'bg-success' : 'bg-warning'; ?> text-white">
            <h5 class="mb-0">
                <i class="bi bi-table"></i> Hasil Pencarian
                <span class="badge bg-light text-dark ms-1"><?php echo $total_item; ?> buku ditemukan</span>
            </h5>
            <?php if ($total_item > 0): ?>
            <small>Halaman <?php echo $page; ?> dari <?php echo $total_page; ?></small>
            <?php endif; ?>
        </div>
 
        <div class="card-body p-0">
 
            <?php if ($total_item > 0): ?>
 
            <!-- Tabel hasil -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Harga</th>
                            <th class="text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no_urut = $offset + 1;
                        foreach ($data_page as $buku):
                            // Warna badge kategori
                            $badge_color = match($buku['kategori']) {
                                'Programming' => 'primary',
                                'Database'    => 'success',
                                'Web Design'  => 'info',
                                'Networking'  => 'warning',
                                default       => 'secondary'
                            };
                        ?>
                        <tr>
                            <td class="text-muted"><?php echo $no_urut++; ?></td>
                            <td><code><?php echo $buku['kode']; ?></code></td>
                            <td>
                                <!-- Highlight keyword pada judul -->
                                <strong><?php echo highlight($buku['judul'], $keyword); ?></strong>
                                <?php if ($buku['tahun'] >= 2024): ?>
                                    <span class="badge bg-danger ms-1">NEW</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $badge_color; ?>">
                                    <?php echo $buku['kategori']; ?>
                                </span>
                            </td>
                            <!-- Highlight keyword pada pengarang -->
                            <td><?php echo highlight($buku['pengarang'], $keyword); ?></td>
                            <td><?php echo $buku['penerbit']; ?></td>
                            <td><?php echo $buku['tahun']; ?></td>
                            <td>Rp <?php echo number_format($buku['harga'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <?php if ($buku['stok'] > 0): ?>
                                    <span class="badge bg-success"><?php echo $buku['stok']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div><!-- /.table-responsive -->
 
            <!-- ====================================================
                 PAGINATION
            ==================================================== -->
            <?php if ($total_page > 1): ?>
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top bg-light">
                <small class="text-muted">
                    Menampilkan <?php echo ($offset + 1); ?>–<?php echo min($offset + $per_page, $total_item); ?>
                    dari <?php echo $total_item; ?> buku
                </small>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
 
                        <!-- Tombol Previous -->
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo build_url(['page' => $page - 1]); ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
 
                        <!-- Nomor halaman -->
                        <?php for ($p = 1; $p <= $total_page; $p++): ?>
                        <li class="page-item <?php echo ($p === $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo build_url(['page' => $p]); ?>">
                                <?php echo $p; ?>
                            </a>
                        </li>
                        <?php endfor; ?>
 
                        <!-- Tombol Next -->
                        <li class="page-item <?php echo ($page >= $total_page) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="<?php echo build_url(['page' => $page + 1]); ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
 
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
 
            <?php else: ?>
            <!-- Tidak ada hasil -->
            <div class="p-4">
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Tidak ada buku yang ditemukan</strong> dengan kriteria pencarian tersebut.
                    Coba ubah filter atau gunakan kata kunci yang berbeda.
                </div>
            </div>
            <?php endif; ?>
 
        </div><!-- /.card-body -->
    </div><!-- /.card -->
 
    <!-- Info parameter pencarian aktif -->
    <?php if ($total_item > 0): ?>
    <div class="alert alert-info mt-3">
        <strong><i class="bi bi-info-circle"></i> Filter Aktif:</strong>
        <ul class="mb-0 mt-1">
            <?php if (!empty($keyword)):  ?><li>Kata kunci: <strong><?php echo $keyword; ?></strong></li><?php endif; ?>
            <?php if (!empty($kategori)): ?><li>Kategori: <strong><?php echo $kategori; ?></strong></li><?php endif; ?>
            <?php if ($min_harga !== ''): ?><li>Harga min: <strong>Rp <?php echo number_format((int)$min_harga, 0, ',', '.'); ?></strong></li><?php endif; ?>
            <?php if ($max_harga !== ''): ?><li>Harga maks: <strong>Rp <?php echo number_format((int)$max_harga, 0, ',', '.'); ?></strong></li><?php endif; ?>
            <?php if (!empty($tahun)):    ?><li>Tahun: <strong><?php echo $tahun; ?></strong></li><?php endif; ?>
            <?php if ($status !== 'semua'): ?><li>Status: <strong><?php echo ucfirst($status); ?></strong></li><?php endif; ?>
            <li>Diurutkan: <strong><?php echo ($sort === 'judul') ? 'Judul A–Z' : (($sort === 'harga') ? 'Harga Termurah' : 'Tahun Terbaru'); ?></strong></li>
        </ul>
    </div>
    <?php endif; ?>
 
    <?php else: ?>
    <!-- ========================================================
         TAMPILAN AWAL — belum search, tampilkan semua buku
    ======================================================== -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">
                <i class="bi bi-book"></i> Semua Buku Perpustakaan
                <span class="badge bg-light text-dark ms-1"><?php echo count($buku_list); ?> buku</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Gunakan form filter di atas untuk mencari buku berdasarkan kriteria tertentu.
                URL pencarian bisa disimpan sebagai bookmark.
            </div>
            <div class="row g-3">
                <?php foreach ($buku_list as $buku):
                    $badge_color = match($buku['kategori']) {
                        'Programming' => 'primary',
                        'Database'    => 'success',
                        'Web Design'  => 'info',
                        'Networking'  => 'warning',
                        default       => 'secondary'
                    };
                ?>
                <div class="col-md-6">
                    <div class="card h-100 border-start border-4
                        border-<?php echo $badge_color; ?>">
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-1">
                                <?php echo $buku['judul']; ?>
                                <?php if ($buku['tahun'] >= 2024): ?>
                                    <span class="badge bg-danger">NEW</span>
                                <?php endif; ?>
                            </h6>
                            <p class="text-muted small mb-2">
                                <?php echo $buku['pengarang']; ?> &mdash;
                                <?php echo $buku['penerbit']; ?>
                                (<?php echo $buku['tahun']; ?>)
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-<?php echo $badge_color; ?>">
                                        <?php echo $buku['kategori']; ?>
                                    </span>
                                    <?php if ($buku['stok'] > 0): ?>
                                        <span class="badge bg-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Habis</span>
                                    <?php endif; ?>
                                </div>
                                <strong class="text-primary">
                                    Rp <?php echo number_format($buku['harga'], 0, ',', '.'); ?>
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
 
</div><!-- /.container -->
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>