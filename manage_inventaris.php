<?php
include('koneksi.php');

if (isset($_POST['tambah_inventaris'])) {
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $query = "INSERT INTO manage_inventaris (nama_barang, jumlah, kondisi, tanggal_masuk) 
              VALUES ('$nama_barang', '$jumlah', '$kondisi', '$tanggal_masuk')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Barang berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_inventaris.php';
            });
          </script>";
}

if (isset($_POST['update_inventaris'])) {
    $id = $_POST['id'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $query = "UPDATE manage_inventaris SET nama_barang='$nama_barang', jumlah='$jumlah', kondisi='$kondisi', tanggal_masuk='$tanggal_masuk' WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Barang berhasil diupdate', 'success').then(function() {
                window.location = 'manage_inventaris.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_inventaris WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Barang berhasil dihapus', 'success').then(function() {
                window.location = 'manage_inventaris.php';
            });
          </script>";
}

$result = mysqli_query(koneksiDB(), "SELECT * FROM manage_inventaris");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="description" content="Website Official Badan Amalan Islam Matholi'ul Anwar UDINUS">
    <meta name="keywords" content="HTML, CSS, JavaScript, Boostrap, PHP">
    <meta name="author" content="Kyuusha">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BAI Matholi'ul Anwar UDINUS</title>        
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Inventaris - BAI Matholi'ul Anwar</h2>

        <!-- Form Tambah Inventaris -->
        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
            </div>
            <div class="col-md-6">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" required>
            </div>
            <div class="col-md-6">
                <label for="kondisi" class="form-label">Kondisi</label>
                <select class="form-select" id="kondisi" name="kondisi" required>
                    <option value="" disabled selected>Pilih Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="perlu_perawatan">Perlu Perawatan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
            </div>
            <div class="col-12">
                <button type="submit" name="tambah_inventaris" class="btn btn-primary w-100">Tambah Barang</button>
            </div>
        </form>

        <!-- Tabel Data Inventaris -->
        <div class="table-responsive mt-4">
            <table class="table table-striped table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['nama_barang']; ?></td>
                        <td><?= $row['jumlah']; ?></td>
                        <td><?= ucfirst($row['kondisi']); ?></td>
                        <td><?= $row['tanggal_masuk']; ?></td>
                        <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['nama_barang']; ?>', '<?= $row['jumlah']; ?>', '<?= $row['kondisi']; ?>', '<?= $row['tanggal_masuk']; ?>')">Edit</button>
                            <!-- Button Hapus -->
                            <button onclick="confirmDelete(<?= $row['id']; ?>)" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Popup Edit Inventaris -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Barang Inventaris</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="edit_nama_barang" name="nama_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="edit_jumlah" name="jumlah" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_kondisi" class="form-label">Kondisi</label>
                                <select class="form-select" id="edit_kondisi" name="kondisi" required>
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="perlu_perawatan">Perlu Perawatan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                <input type="date" class="form-control" id="edit_tanggal_masuk" name="tanggal_masuk" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_inventaris" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Button Kembali -->
        <div class="text-center mt-4">
            <a href="dashboard_admin.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function openEditModal(id, namaBarang, jumlah, kondisi, tanggalMasuk) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_barang').value = namaBarang;
            document.getElementById('edit_jumlah').value = jumlah;
            document.getElementById('edit_kondisi').value = kondisi;
            document.getElementById('edit_tanggal_masuk').value = tanggalMasuk;
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'manage_inventaris.php?delete_id=' + id;
                }
            });
        }
    </script>
</body>
</html>
