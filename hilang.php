<?php 
include 'layout.php';

// Fitur Aksi Cepat: Ubah Status Penanganan & Berkas
if (isset($_POST['update_status_hilang'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $status_baru = mysqli_real_escape_string($koneksi, $_POST['status']);
    mysqli_query($koneksi, "UPDATE meter_hilang SET status='$status_baru' WHERE id='$id'");
    echo "<script>alert('Status kehilangan berhasil diperbarui!'); window.location='meter_hilang.php';</script>";
}

// Logika Filter Otomatis
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query_str = "SELECT * FROM meter_hilang WHERE 1=1";

if ($filter_status != '') {
    $query_str .= " AND status = '$filter_status'";
}
if ($search != '') {
    $query_str .= " AND (no_meter LIKE '%$search%' OR nama_pelanggan LIKE '%$search%')";
}
$query_str .= " ORDER BY id DESC";
$data = mysqli_query($koneksi, $query_str);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark m-0">Kelola Laporan Kehilangan</h3>
        <p class="text-muted small m-0">Validasi berkas administrasi fisik surat laporan kehilangan dari kepolisian.</p>
    </div>
    <a href="tambah_meter_hilang.php" class="btn btn-danger shadow-sm">
        <i class="fa-solid fa-plus me-1"></i> Tambah Laporan Hilang
    </a>
</div>

<div class="card border-0 shadow-sm p-3 bg-white mb-4" style="border-radius: 12px;">
    <form method="GET" action="" class="row g-2">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Cari nomor meter atau nama pelanggan..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status Berkas --</option>
                <option value="Menunggu" <?= $filter_status == 'Menunggu' ? 'selected' : ''; ?>>Menunggu (Berkas Diperiksa)</option>
                <option value="Diproses" <?= $filter_status == 'Diproses' ? 'selected' : ''; ?>>Diproses (Pemasangan Baru)</option>
                <option value="Selesai" <?= $filter_status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter Data</button>
        </div>
    </form>
</div>

<div class="table-responsive bg-white p-4 shadow-sm rounded-4">
    <table class="table table-hover align-middle m-0">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>No Meter</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Hilang</th>
                <th class="text-center">Berkas Surat Polisi</th>
                <th>Status Berkas</th>
                <th class="text-center">Aksi Cepat</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if ($data && mysqli_num_rows($data) > 0):
                while ($row = mysqli_fetch_assoc($data)):
                    $badge = $row['status'] == 'Menunggu' ? 'bg-warning text-dark' : ($row['status'] == 'Diproses' ? 'bg-primary' : 'bg-success');
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><b class="text-danger"><?= htmlspecialchars($row['no_meter']); ?></b></td>
                <td>
                    <div class="fw-bold"><?= htmlspecialchars($row['nama_pelanggan']); ?></div>
                    <small class="text-muted"><?= htmlspecialchars($row['alamat']); ?></small>
                </td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_lapor'])); ?></td>
                <td class="text-center">
                    <?php if (!empty($row['foto_surat_hilang'])): ?>
                        <a href="uploads/<?= $row['foto_surat_hilang']; ?>" target="_blank" class="btn btn-sm btn-outline-success px-3">
                            <i class="fa-solid fa-file-arrow-down me-1"></i> Unduh Berkas
                        </a>
                    <?php else: ?>
                        <span class="text-muted small italic"><i class="fa-solid fa-circle-xmark text-danger"></i> Tidak Ada Berkas</span>
                    <?php endif; ?>
                </td>
                <td><span class="badge <?= $badge; ?>"><?= $row['status']; ?></span></td>
                <td class="text-center">
                    <form method="POST" action="" class="d-inline-flex gap-1 align-items-center">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <select name="status" class="form-select form-select-sm" style="width: 110px;">
                            <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':''; ?>>Menunggu</option>
                            <option value="Diproses" <?= $row['status']=='Diproses'?'selected':''; ?>>Diproses</option>
                            <option value="Selesai" <?= $row['status']=='Selesai'?'selected':''; ?>>Selesai</option>
                        </select>
                        <button type="submit" name="update_status_hilang" class="btn btn-sm btn-dark">
                            <i class="fa-solid fa-save"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php 
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">Tidak ada daftar berkas kehilangan aktif saat ini.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>