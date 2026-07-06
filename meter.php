<?php 
include 'layout.php';

// Fitur Aksi Cepat: Ubah Status Penanganan
if (isset($_POST['update_status'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $status_baru = mysqli_real_escape_string($koneksi, $_POST['status']);
    mysqli_query($koneksi, "UPDATE meter_rusak SET status='$status_baru' WHERE id='$id'");
    echo "<script>alert('Status penanganan berhasil diperbarui!'); window.location='meter_rusak.php';</script>";
}

// Logika Filter Otomatis dari Dashboard
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query_str = "SELECT * FROM meter_rusak WHERE 1=1";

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
        <h3 class="fw-bold text-dark m-0">Kelola Laporan Kerusakan</h3>
        <p class="text-muted small m-0">Daftar antrean perbaikan fisik dan penggantian unit water meter pelanggan.</p>
    </div>
    <a href="tambah_meter_rusak.php" class="btn btn-primary shadow-sm" style="background: #0f4c81; border: none;">
        <i class="fa-solid fa-plus me-1"></i> Tambah Laporan Baru
    </a>
</div>

<div class="card border-0 shadow-sm p-3 bg-white mb-4" style="border-radius: 12px;">
    <form method="GET" action="" class="row g-2">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Cari nomor meter atau nama pelanggan..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Semua Status Penanganan --</option>
                <option value="Menunggu" <?= $filter_status == 'Menunggu' ? 'selected' : ''; ?>>Menunggu (Belum Diproses)</option>
                <option value="Diproses" <?= $filter_status == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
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
                <th>Jenis Kerusakan</th>
                <th>Tanggal Lapor</th>
                <th>Status</th>
                <th class="text-center">Aksi Cepat</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($data) > 0):
                while ($row = mysqli_fetch_assoc($data)):
                    $badge = $row['status'] == 'Menunggu' ? 'bg-warning text-dark' : ($row['status'] == 'Diproses' ? 'bg-primary' : 'bg-success');
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><b class="text-primary"><?= htmlspecialchars($row['no_meter']); ?></b></td>
                <td>
                    <div class="fw-bold"><?= htmlspecialchars($row['nama_pelanggan']); ?></div>
                    <small class="text-muted"><?= htmlspecialchars($row['alamat']); ?></small>
                </td>
                <td><span class="text-danger font-monospace"><?= htmlspecialchars($row['jenis_kerusakan']); ?></span></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_lapor'])); ?></td>
                <td><span class="badge <?= $badge; ?>"><?= $row['status']; ?></span></td>
                <td class="text-center">
                    <form method="POST" action="" class="d-inline-flex gap-1 align-items-center">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <select name="status" class="form-select form-select-sm" style="width: 110px;">
                            <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':''; ?>>Menunggu</option>
                            <option value="Diproses" <?= $row['status']=='Diproses'?'selected':''; ?>>Diproses</option>
                            <option value="Selesai" <?= $row['status']=='Selesai'?'selected':''; ?>>Selesai</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-sm btn-dark" title="Simpan Status">
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php 
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">Tidak ada daftar laporan kerusakan aktif saat ini.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>