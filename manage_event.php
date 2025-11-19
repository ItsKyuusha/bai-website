<?php
include('koneksi.php');

if (isset($_POST['tambah_event'])) {
    $penyelenggara = $_POST['penyelenggara'];
    $nama_event = $_POST['nama_event'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $pengisi = $_POST['pengisi'];
    $deskripsi = $_POST['deskripsi'];

    $query = "INSERT INTO manage_event (penyelenggara, nama_event, tanggal, lokasi, pengisi, deskripsi) 
              VALUES ('$penyelenggara', '$nama_event', '$tanggal', '$lokasi', '$pengisi', '$deskripsi')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Event berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_event.php';
            });
          </script>";
}

if (isset($_POST['update_event'])) {
    $id = $_POST['id'];
    $penyelenggara = $_POST['penyelenggara'];
    $nama_event = $_POST['nama_event'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $pengisi = $_POST['pengisi'];
    $deskripsi = $_POST['deskripsi'];

    $query = "UPDATE manage_event SET penyelenggara='$penyelenggara', nama_event='$nama_event', tanggal='$tanggal', lokasi='$lokasi', pengisi='$pengisi', deskripsi='$deskripsi' WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Event berhasil diupdate', 'success').then(function() {
                window.location = 'manage_event.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_event WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Event berhasil dihapus', 'success').then(function() {
                window.location = 'manage_event.php';
            });
          </script>";
}

$result = mysqli_query(koneksiDB(), "SELECT * FROM manage_event");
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
        <h2 class="text-center">Manage Event - BAI Matholi'ul Anwar</h2>

        <!-- Form Tambah Event -->
        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="penyelenggara" class="form-label">Penyelenggara</label>
                <input type="text" class="form-control" id="penyelenggara" name="penyelenggara" required>
            </div>
            <div class="col-md-6">
                <label for="nama_event" class="form-label">Nama Event</label>
                <input type="text" class="form-control" id="nama_event" name="nama_event" required>
            </div>
            <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" required>
            </div>
            <div class="col-md-6">
                <label for="pengisi" class="form-label">Pengisi</label>
                <input type="text" class="form-control" id="pengisi" name="pengisi" required>
            </div>
            <div class="col-md-6">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
            </div>
            <div class="col-12">
                <button type="submit" name="tambah_event" class="btn btn-primary w-100">Tambah Event</button>
            </div>
        </form>

        <!-- Tabel Data Event -->
        <div class="table-responsive mt-4">
            <table class="table table-striped table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Penyelenggara</th>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Pengisi</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['penyelenggara']; ?></td>
                        <td><?= $row['nama_event']; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= $row['lokasi']; ?></td>
                        <td><?= $row['pengisi']; ?></td>
                        <td><?= $row['deskripsi']; ?></td>
                        <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['penyelenggara']; ?>', '<?= $row['nama_event']; ?>', '<?= $row['tanggal']; ?>', '<?= $row['lokasi']; ?>', '<?= $row['pengisi']; ?>', '<?= $row['deskripsi']; ?>')">Edit</button>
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

        <!-- Modal Popup Edit Event -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Event</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_penyelenggara" class="form-label">Penyelenggara</label>
                                <input type="text" class="form-control" id="edit_penyelenggara" name="penyelenggara" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_nama_event" class="form-label">Nama Event</label>
                                <input type="text" class="form-control" id="edit_nama_event" name="nama_event" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_pengisi" class="form-label">Pengisi</label>
                                <input type="text" class="form-control" id="edit_pengisi" name="pengisi" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_event" class="btn btn-primary">Simpan</button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openEditModal(id, penyelenggara, nama_event, tanggal, lokasi, pengisi, deskripsi) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_penyelenggara').value = penyelenggara;
            document.getElementById('edit_nama_event').value = nama_event;
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_lokasi').value = lokasi;
            document.getElementById('edit_pengisi').value = pengisi;
            document.getElementById('edit_deskripsi').value = deskripsi;
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Event ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'manage_event.php?delete_id=' + id;
                }
            });
        }
    </script>
</body>
</html>
