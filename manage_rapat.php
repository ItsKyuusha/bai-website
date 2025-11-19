<?php
include('koneksi.php');

if (isset($_POST['tambah_rapat'])) {
    $penyelenggara = $_POST['penyelenggara'];
    $topik = $_POST['topik'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $link_notulensi = $_POST['link_notulensi'];
    $lokasi = $_POST['lokasi'];

    $query = "INSERT INTO manage_rapat (penyelenggara, topik, tanggal, waktu_mulai, waktu_selesai, link_notulensi, lokasi) 
              VALUES ('$penyelenggara', '$topik', '$tanggal', '$waktu_mulai', '$waktu_selesai', '$link_notulensi', '$lokasi')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Rapat berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_rapat.php';
            });
          </script>";
}

if (isset($_POST['update_rapat'])) {
    $id = $_POST['id'];
    $penyelenggara = $_POST['penyelenggara'];
    $topik = $_POST['topik'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $link_notulensi = $_POST['link_notulensi'];
    $lokasi = $_POST['lokasi'];

    $query = "UPDATE manage_rapat SET penyelenggara='$penyelenggara', topik='$topik', tanggal='$tanggal', 
              waktu_mulai='$waktu_mulai', waktu_selesai='$waktu_selesai', link_notulensi='$link_notulensi', lokasi='$lokasi' 
              WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Rapat berhasil diupdate', 'success').then(function() {
                window.location = 'manage_rapat.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_rapat WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Rapat berhasil dihapus', 'success').then(function() {
                window.location = 'manage_rapat.php';
            });
          </script>";
}

$result = mysqli_query(koneksiDB(), "SELECT * FROM manage_rapat");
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
        <h2 class="text-center">Manage Rapat - BAI Matholi'ul Anwar</h2>

        <!-- Form Tambah Rapat -->
        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="penyelenggara" class="form-label">Penyelenggara</label>
                <input type="text" class="form-control" id="penyelenggara" name="penyelenggara" required>
            </div>
            <div class="col-md-6">
                <label for="topik" class="form-label">Topik</label>
                <input type="text" class="form-control" id="topik" name="topik" required>
            </div>
            <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6">
                <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
            </div>
            <div class="col-md-6">
                <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
            </div>
            <div class="col-md-6">
                <label for="link_notulensi" class="form-label">Link Notulensi</label>
                <input type="url" class="form-control" id="link_notulensi" name="link_notulensi" required>
            </div>
            <div class="col-md-6">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" required>
            </div>
            <div class="col-12">
                <button type="submit" name="tambah_rapat" class="btn btn-primary w-100">Tambah Rapat</button>
            </div>
        </form>

        <!-- Tabel Data Rapat -->
        <div class="table-responsive mt-4">
            <table class="table table-striped table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Penyelenggara</th>
                        <th>Topik</th>
                        <th>Tanggal</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Link Notulensi</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['penyelenggara']; ?></td>
                        <td><?= $row['topik']; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= $row['waktu_mulai']; ?></td>
                        <td><?= $row['waktu_selesai']; ?></td>
                        <td><a href="<?= $row['link_notulensi']; ?>" target="_blank">Link Notulensi</a></td>
                        <td><?= $row['lokasi']; ?></td>
                        <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['penyelenggara']; ?>', '<?= $row['topik']; ?>', '<?= $row['tanggal']; ?>', '<?= $row['waktu_mulai']; ?>', '<?= $row['waktu_selesai']; ?>', '<?= $row['link_notulensi']; ?>', '<?= $row['lokasi']; ?>')">Edit</button>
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

        <!-- Modal Popup Edit Rapat -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Rapat</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_penyelenggara" class="form-label">Penyelenggara</label>
                                <input type="text" class="form-control" id="edit_penyelenggara" name="penyelenggara" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_topik" class="form-label">Topik</label>
                                <input type="text" class="form-control" id="edit_topik" name="topik" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_waktu_mulai" class="form-label">Waktu Mulai</label>
                                <input type="time" class="form-control" id="edit_waktu_mulai" name="waktu_mulai" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_waktu_selesai" class="form-label">Waktu Selesai</label>
                                <input type="time" class="form-control" id="edit_waktu_selesai" name="waktu_selesai" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_link_notulensi" class="form-label">Link Notulensi</label>
                                <input type="url" class="form-control" id="edit_link_notulensi" name="link_notulensi" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_rapat" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Button Kembali -->
    <div class="text-center mt-4">
        <a href="dashboard_admin.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <script>
        function openEditModal(id, penyelenggara, topik, tanggal, waktu_mulai, waktu_selesai, link_notulensi, lokasi) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_penyelenggara').value = penyelenggara;
            document.getElementById('edit_topik').value = topik;
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_waktu_mulai').value = waktu_mulai;
            document.getElementById('edit_waktu_selesai').value = waktu_selesai;
            document.getElementById('edit_link_notulensi').value = link_notulensi;
            document.getElementById('edit_lokasi').value = lokasi;
            var myModal = new bootstrap.Modal(document.getElementById('editModal'));
            myModal.show();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Rapat ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'manage_rapat.php?delete_id=' + id;
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
