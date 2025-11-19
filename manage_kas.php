<?php
include('koneksi.php');

if (isset($_POST['tambah_kas'])) {
    $tanggal = $_POST['tanggal'];
    $pemasukan = $_POST['pemasukan'];
    $pengeluaran = $_POST['pengeluaran'];
    $keterangan = $_POST['keterangan'];
    $penanggung_jawab = $_POST['penanggung_jawab'];

    $query = "INSERT INTO manage_kas (tanggal, pemasukan, pengeluaran, keterangan, penanggung_jawab) 
              VALUES ('$tanggal', '$pemasukan', '$pengeluaran', '$keterangan', '$penanggung_jawab')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Data kas berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_kas.php';
            });
          </script>";
}

if (isset($_POST['update_kas'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $pemasukan = $_POST['pemasukan'];
    $pengeluaran = $_POST['pengeluaran'];
    $keterangan = $_POST['keterangan'];
    $penanggung_jawab = $_POST['penanggung_jawab'];

    $query = "UPDATE manage_kas SET tanggal='$tanggal', pemasukan='$pemasukan', pengeluaran='$pengeluaran', keterangan='$keterangan', penanggung_jawab='$penanggung_jawab' WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Data kas berhasil diupdate', 'success').then(function() {
                window.location = 'manage_kas.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_kas WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Data kas berhasil dihapus', 'success').then(function() {
                window.location = 'manage_kas.php';
            });
          </script>";
}

$result = mysqli_query(koneksiDB(), "SELECT * FROM manage_kas");

$total_pemasukan = 0;
$total_pengeluaran = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $total_pemasukan += $row['pemasukan'];
    $total_pengeluaran += $row['pengeluaran'];
}
$total_saldo = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Kas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Kas - BAI Matholi'ul Anwar</h2>

        <!-- Form Tambah Kas -->
        <form action="" method="POST" class="row g-3">
            <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6">
                <label for="pemasukan" class="form-label">Pemasukan</label>
                <input type="number" class="form-control" id="pemasukan" name="pemasukan" required>
            </div>
            <div class="col-md-6">
                <label for="pengeluaran" class="form-label">Pengeluaran</label>
                <input type="number" class="form-control" id="pengeluaran" name="pengeluaran" required>
            </div>
            <div class="col-md-6">
                <label for="keterangan" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keterangan" name="keterangan" required>
            </div>
            <div class="col-md-6">
                <label for="penanggung_jawab" class="form-label">Penanggung Jawab</label>
                <input type="text" class="form-control" id="penanggung_jawab" name="penanggung_jawab" required>
            </div>
            <div class="col-12">
                <button type="submit" name="tambah_kas" class="btn btn-primary w-100">Tambah Kas</button>
            </div>
        </form>

        <!-- Tabel Data Kas -->
        <div class="table-responsive mt-4">
            <table class="table table-striped table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Keterangan</th>
                        <th>Penanggung Jawab</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php
                    $result = mysqli_query(koneksiDB(), "SELECT * FROM manage_kas");
                    while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= number_format($row['pemasukan'], 0, ',', '.'); ?></td>
                        <td><?= number_format($row['pengeluaran'], 0, ',', '.'); ?></td>
                        <td><?= $row['keterangan']; ?></td>
                        <td><?= $row['penanggung_jawab']; ?></td>
                        <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['tanggal']; ?>', '<?= $row['pemasukan']; ?>', '<?= $row['pengeluaran']; ?>', '<?= $row['keterangan']; ?>', '<?= $row['penanggung_jawab']; ?>')">Edit</button>
                            <!-- Button Hapus -->
                            <button onclick="confirmDelete(<?= $row['id']; ?>)" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-dark text-center">
                    <tr>
                        <th colspan="1">Total</th>
                        <th><?= number_format($total_pemasukan, 0, ',', '.'); ?></th>
                        <th><?= number_format($total_pengeluaran, 0, ',', '.'); ?></th>
                        <th colspan="3">Saldo: <?= number_format($total_saldo, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Modal Popup Edit Kas -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Kas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_pemasukan" class="form-label">Pemasukan</label>
                                <input type="number" class="form-control" id="edit_pemasukan" name="pemasukan" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_pengeluaran" class="form-label">Pengeluaran</label>
                                <input type="number" class="form-control" id="edit_pengeluaran" name="pengeluaran" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_keterangan" class="form-label">Keterangan</label>
                                <input type="text" class="form-control" id="edit_keterangan" name="keterangan" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_penanggung_jawab" class="form-label">Penanggung Jawab</label>
                                <input type="text" class="form-control" id="edit_penanggung_jawab" name="penanggung_jawab" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_kas" class="btn btn-primary">Update</button>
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
        function openEditModal(id, tanggal, pemasukan, pengeluaran, keterangan, penanggung_jawab) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_pemasukan').value = pemasukan;
            document.getElementById('edit_pengeluaran').value = pengeluaran;
            document.getElementById('edit_keterangan').value = keterangan;
            document.getElementById('edit_penanggung_jawab').value = penanggung_jawab;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data kas ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'manage_kas.php?delete_id=' + id;
                }
            });
        }
    </script>
</body>
</html>
