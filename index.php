<?php
include 'koneksi.php';

// 1. CREATE (Tambah Data Anggota)
if (isset($_POST['simpan'])) {
    $kode_anggota  = $_POST['kode_anggota'];
    $nama          = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir  = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $telepon       = $_POST['telepon'];
    $alamat        = $_POST['alamat'];

    $query = mysqli_query($koneksi, "INSERT INTO anggota (kode_anggota, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, telepon, alamat) VALUES ('$kode_anggota', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$telepon', '$alamat')");
    if ($query) {
        header("Location: index.php?pesan=tambah");
        exit;
    } else {
        $error = "Gagal menambah data: " . mysqli_error($koneksi);
    }
}

// 2. UPDATE (Ubah Data Anggota)
if (isset($_POST['update'])) {
    $id_perpus     = $_POST['id_perpus'];
    $kode_anggota  = $_POST['kode_anggota'];
    $nama          = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir  = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $telepon       = $_POST['telepon'];
    $alamat        = $_POST['alamat'];

    $query = mysqli_query($koneksi, "UPDATE anggota SET kode_anggota='$kode_anggota', nama='$nama', jenis_kelamin='$jenis_kelamin', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', telepon='$telepon', alamat='$alamat' WHERE id_perpus='$id_perpus'");
    if ($query) {
        header("Location: index.php?pesan=ubah");
        exit;
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}

// 3. DELETE (Hapus Data Anggota)
if (isset($_GET['hapus'])) {
    $id_perpus = $_GET['hapus'];
    $query = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_perpus='$id_perpus'");
    if ($query) {
        header("Location: index.php?pesan=hapus");
        exit;
    } else {
        $error = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Anggota Perpustakaan - Bootstrap 5</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-3 fw-bold text-center">Manajemen Data Anggota Perpustakaan</h3>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            if ($_GET['pesan'] == 'tambah') echo "Data anggota berhasil ditambahkan!";
            elseif ($_GET['pesan'] == 'ubah') echo "Data anggota berhasil diperbarui!";
            elseif ($_GET['pesan'] == 'hapus') echo "Data anggota berhasil dihapus!";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <!-- FORM CREATE -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-semibold">Tambah Anggota Baru</div>
        <div class="card-body">
            <form method="POST">
                <div class="row g-2">
                    <div class="col-6 col-md-4">
                        <label class="form-label">Kode Anggota</label>
                        <input type="text" name="kode_anggota" class="form-control" placeholder="ANG-007" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="laki-laki">Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" maxlength="12" class="form-control" placeholder="081234567890" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control" required></textarea>
                    </div>
                </div>
                <button type="submit" name="simpan" class="btn btn-success w-100 mt-3">+ Simpan Anggota</button>
            </form>
        </div>
    </div>

    <!-- TABEL READ, UPDATE & DELETE -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-semibold">Daftar Anggota Perpustakaan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat, Tgl Lahir</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_perpus ASC");
                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><?= $row['id_perpus']; ?></td>
                        <td><?= htmlspecialchars($row['kode_anggota']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                        <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . $row['tanggal_lahir']; ?></td>
                        <td><?= htmlspecialchars($row['telepon']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td class="text-nowrap">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_perpus']; ?>">Edit</button>
                            <a href="index.php?hapus=<?= $row['id_perpus']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
                        </td>
                    </tr>

                    <!-- MODAL EDIT (UPDATE) -->
                    <div class="modal fade" id="editModal<?= $row['id_perpus']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title fw-bold">Edit Anggota (<?= htmlspecialchars($row['kode_anggota']); ?>)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id_perpus" value="<?= $row['id_perpus']; ?>">
                                        <div class="mb-2">
                                            <label class="form-label">Kode Anggota</label>
                                            <input type="text" name="kode_anggota" class="form-control" value="<?= htmlspecialchars($row['kode_anggota']); ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']); ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Jenis Kelamin</label>
                                            <select name="jenis_kelamin" class="form-select" required>
                                                <option value="laki-laki" <?= $row['jenis_kelamin'] == 'laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                                <option value="perempuan" <?= $row['jenis_kelamin'] == 'perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Tempat Lahir</label>
                                            <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($row['tempat_lahir']); ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Tanggal Lahir</label>
                                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $row['tanggal_lahir']; ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Telepon</label>
                                            <input type="text" name="telepon" maxlength="12" class="form-control" value="<?= htmlspecialchars($row['telepon']); ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label">Alamat</label>
                                            <textarea name="alamat" rows="2" class="form-control" required><?= htmlspecialchars($row['alamat']); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
