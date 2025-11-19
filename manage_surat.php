<?php
include('koneksi.php');

if (isset($_POST['tambah_surat'])) {
    $no_surat = $_POST['no_surat'];
    $pengirim = $_POST['pengirim'];
    $penerima = $_POST['penerima'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $jenis_surat = $_POST['jenis_surat'];

    $query = "INSERT INTO manage_surat (no_surat, pengirim, penerima, tanggal, perihal, jenis_surat) 
              VALUES ('$no_surat', '$pengirim', '$penerima', '$tanggal', '$perihal', '$jenis_surat')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Surat berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_surat.php';
            });
          </script>";
}

if (isset($_POST['update_surat'])) {
    $id = $_POST['id'];
    $no_surat = $_POST['no_surat'];
    $pengirim = $_POST['pengirim'];
    $penerima = $_POST['penerima'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $jenis_surat = $_POST['jenis_surat'];

    $query = "UPDATE manage_surat SET no_surat='$no_surat', pengirim='$pengirim', penerima='$penerima', tanggal='$tanggal', perihal='$perihal', jenis_surat='$jenis_surat' WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Surat berhasil diupdate', 'success').then(function() {
                window.location = 'manage_surat.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_surat WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Surat berhasil dihapus', 'success').then(function() {
                window.location = 'manage_surat.php';
            });
          </script>";
}

$result = mysqli_query(koneksiDB(), "SELECT * FROM manage_surat");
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Surat Menyurat - BAI Matholi'ul Anwar</h2>

        <!-- Form Tambah Surat Menyurat -->
        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="no_surat" class="form-label">No. Surat</label>
                <input type="text" class="form-control" id="no_surat" name="no_surat" required>
            </div>
            <div class="col-md-6">
                <label for="pengirim" class="form-label">Pengirim</label>
                <input type="text" class="form-control" id="pengirim" name="pengirim" required>
            </div>
            <div class="col-md-6">
                <label for="penerima" class="form-label">Penerima</label>
                <input type="text" class="form-control" id="penerima" name="penerima" required>
            </div>
            <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6">
                <label for="perihal" class="form-label">Perihal</label>
                <input type="text" class="form-control" id="perihal" name="perihal" required>
            </div>
            <div class="col-md-6">
                <label for="jenis_surat" class="form-label">Jenis Surat</label>
                <select class="form-select" id="jenis_surat" name="jenis_surat" required>
                    <option value="" disabled selected>Pilih Jenis Surat</option>
                    <option value="masuk">Surat Masuk</option>
                    <option value="keluar">Surat Keluar</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" name="tambah_surat" class="btn btn-primary w-100">Tambah Surat</button>
            </div>
        </form>

        <!-- Tabel Data Surat -->
        <div class="table-responsive mt-4">
            <table class="table table-striped table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No Surat</th>
                        <th>Pengirim</th>
                        <th>Penerima</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Jenis Surat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['no_surat']; ?></td>
                        <td><?= $row['pengirim']; ?></td>
                        <td><?= $row['penerima']; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= $row['perihal']; ?></td>
                        <td><?= ucfirst($row['jenis_surat']); ?></td>
                        <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['no_surat']; ?>', '<?= $row['pengirim']; ?>', '<?= $row['penerima']; ?>', '<?= $row['tanggal']; ?>', '<?= $row['perihal']; ?>', '<?= $row['jenis_surat']; ?>')">Edit</button>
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

        <!-- Modal Popup Edit Surat -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Surat</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_no_surat" class="form-label">No. Surat</label>
                                <input type="text" class="form-control" id="edit_no_surat" name="no_surat" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_pengirim" class="form-label">Pengirim</label>
                                <input type="text" class="form-control" id="edit_pengirim" name="pengirim" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_penerima" class="form-label">Penerima</label>
                                <input type="text" class="form-control" id="edit_penerima" name="penerima" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_perihal" class="form-label">Perihal</label>
                                <input type="text" class="form-control" id="edit_perihal" name="perihal" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_jenis_surat" class="form-label">Jenis Surat</label>
                                <select class="form-select" id="edit_jenis_surat" name="jenis_surat" required>
                                    <option value="masuk">Surat Masuk</option>
                                    <option value="keluar">Surat Keluar</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_surat" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Button Kembali -->
        <div class="text-center mt-4">
            <a href="dashboard_admin.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function openEditModal(id, noSurat, pengirim, penerima, tanggal, perihal, jenisSurat) {
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_no_surat').value = noSurat;
                document.getElementById('edit_pengirim').value = pengirim;
                document.getElementById('edit_penerima').value = penerima;
                document.getElementById('edit_tanggal').value = tanggal;
                document.getElementById('edit_perihal').value = perihal;
                document.getElementById('edit_jenis_surat').value = jenisSurat;
                var editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            }
            function confirmDelete(id) {
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'manage_surat.php?delete_id=' + id;
                    }
                })
            }
        </script>
    </body>
</html>
