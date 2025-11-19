<?php
include('koneksi.php');

if (isset($_POST['tambah_anggota'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $asal_kota = $_POST['asal_kota'];
    $ang_bai = $_POST['ang_bai'];
    $ang_kampus = $_POST['ang_kampus'];
    $prodi = $_POST['prodi'];
    $fakultas = $_POST['fakultas'];
    $jabatan = $_POST['jabatan'];

    $query = "INSERT INTO manage_anggota (nama, nim, tgl_lahir, alamat, asal_kota, ang_bai, ang_kampus, prodi, fakultas, jabatan) 
              VALUES ('$nama', '$nim', '$tgl_lahir', '$alamat', '$asal_kota', '$ang_bai', '$ang_kampus', '$prodi', '$fakultas', '$jabatan')";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Anggota berhasil ditambahkan', 'success').then(function() {
                window.location = 'manage_anggota.php';
            });
          </script>";
}

if (isset($_POST['update_anggota'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $asal_kota = $_POST['asal_kota'];
    $ang_bai = $_POST['ang_bai'];
    $ang_kampus = $_POST['ang_kampus'];
    $prodi = $_POST['prodi'];
    $fakultas = $_POST['fakultas'];
    $jabatan = $_POST['jabatan'];

    $query = "UPDATE manage_anggota SET nama='$nama', nim='$nim', tgl_lahir='$tgl_lahir', alamat='$alamat', 
              asal_kota='$asal_kota', ang_bai='$ang_bai', ang_kampus='$ang_kampus', prodi='$prodi', fakultas='$fakultas', jabatan='$jabatan' WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Berhasil', 'Data anggota berhasil diupdate', 'success').then(function() {
                window.location = 'manage_anggota.php';
            });
          </script>";
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $query = "DELETE FROM manage_anggota WHERE id='$id'";
    mysqli_query(koneksiDB(), $query);
    echo "<script>
            Swal.fire('Dihapus', 'Data anggota berhasil dihapus', 'success').then(function() {
                window.location = 'manage_anggota.php';
            });
          </script>";
}

$result_pengurus = mysqli_query(koneksiDB(), "SELECT * FROM manage_anggota WHERE jabatan != 'anggota'");
$result_anggota = mysqli_query(koneksiDB(), "SELECT * FROM manage_anggota WHERE jabatan = 'anggota'");
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="description" content="Website Official Badan Amalan Islam Matholi'ul Anwar UDINUS">
        <meta name="keywords" content="HTML, CSS, JavaScript, Boostrap, PHP">
        <meta name="author" content="Kyuusha">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="img/logo bai.png" type="image/x-icon"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <div class="container mt-5">
            <h2 class="text-center">Manage Anggota - BAI Matholi'ul Anwar</h2>

            <!-- Form Tambah Anggota -->
            <form action="" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="col-md-6">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>
                <div class="col-md-6">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                </div>
                <div class="col-md-6">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" required>
                </div>
                <div class="col-md-6">
                    <label for="asal_kota" class="form-label">Asal Kota</label>
                    <input type="text" class="form-control" id="asal_kota" name="asal_kota" required>
                </div>
                <div class="col-md-6">
                    <label for="ang_bai" class="form-label">Angkatan BAI</label>
                    <input type="text" class="form-control" id="ang_bai" name="ang_bai" required>
                </div>
                <div class="col-md-6">
                    <label for="ang_kampus" class="form-label">Angkatan Kampus</label>
                    <input type="text" class="form-control" id="ang_kampus" name="ang_kampus" required>
                </div>
                <div class="col-md-6">
                    <label for="prodi" class="form-label">Prodi</label>
                    <input type="text" class="form-control" id="prodi" name="prodi" required>
                </div>
                <div class="col-md-6">
                    <label for="fakultas" class="form-label">Fakultas</label>
                    <input type="text" class="form-control" id="fakultas" name="fakultas" required>
                </div>
                <div class="col-md-6">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="tambah_anggota" class="btn btn-primary w-100">Tambah Anggota</button>
                </div>
            </form>

        <!-- Tabel Pengurus -->
        <h3 class="mt-5">Data Pengurus</h3>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>NIM</th>
                    <th>Tgl Lahir</th>
                    <th>Alamat</th>
                    <th>Asal Kota</th>
                    <th>Ang BAI</th>
                    <th>Ang Kampus</th>
                    <th>Prodi</th>
                    <th>Fakultas</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_pengurus) > 0): ?>
                <?php 
                $no_pengurus = 1;
                while ($row = mysqli_fetch_assoc($result_pengurus)): ?>
                <tr>
                    <td><?= $no_pengurus++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgl_lahir'])); ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['asal_kota']; ?></td>
                    <td><?= $row['ang_bai']; ?></td>
                    <td><?= $row['ang_kampus']; ?></td>
                    <td><?= $row['prodi']; ?></td>
                    <td><?= $row['fakultas']; ?></td>
                    <td><?= $row['jabatan']; ?></td>
                    <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['nama']; ?>', '<?= $row['nim']; ?>', '<?= $row['tgl_lahir']; ?>', '<?= $row['alamat']; ?>', '<?= $row['asal_kota']; ?>', '<?= $row['ang_bai']; ?>', '<?= $row['ang_kampus']; ?>', '<?= $row['prodi']; ?>', '<?= $row['fakultas']; ?>', '<?= $row['jabatan']; ?>')">Edit</button>
                            <!-- Button Hapus -->
                            <button onclick="confirmDelete(<?= $row['id']; ?>)" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Tabel Anggota -->
        <h3 class="mt-5">Data Anggota</h3>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>NIM</th>
                    <th>Tgl Lahir</th>
                    <th>Alamat</th>
                    <th>Asal Kota</th>
                    <th>Ang BAI</th>
                    <th>Ang Kampus</th>
                    <th>Prodi</th>
                    <th>Fakultas</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result_anggota) > 0): ?>
                <?php 
                $no_anggota = 1;
                while ($row = mysqli_fetch_assoc($result_anggota)): ?>
                <tr>
                    <td><?= $no_anggota++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tgl_lahir'])); ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['asal_kota']; ?></td>
                    <td><?= $row['ang_bai']; ?></td>
                    <td><?= $row['ang_kampus']; ?></td>
                    <td><?= $row['prodi']; ?></td>
                    <td><?= $row['fakultas']; ?></td>
                    <td><?= $row['jabatan']; ?></td>
                    <td class="text-center">
                            <!-- Button Edit -->
                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?= $row['id']; ?>, '<?= $row['nama']; ?>', '<?= $row['nim']; ?>', '<?= $row['tgl_lahir']; ?>', '<?= $row['alamat']; ?>', '<?= $row['asal_kota']; ?>', '<?= $row['ang_bai']; ?>', '<?= $row['ang_kampus']; ?>', '<?= $row['prodi']; ?>', '<?= $row['fakultas']; ?>', '<?= $row['jabatan']; ?>')">Edit</button>
                            <!-- Button Hapus -->
                            <button onclick="confirmDelete(<?= $row['id']; ?>)" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">Tidak ada data</td>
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
                            <h5 class="modal-title" id="editModalLabel">Edit Anggota</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="mb-3">
                                <label for="edit_nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="edit_nama" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="edit_nim" name="nim" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="edit_tgl_lahir" name="tgl_lahir" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_alamat" class="form-label">Alamat</label>
                                <input type="text" class="form-control" id="edit_alamat" name="alamat" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_asal_kota" class="form-label">Asal Kota</label>
                                <input type="text" class="form-control" id="edit_asal_kota" name="asal_kota" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_ang_bai" class="form-label">Angkatan BAI</label>
                                <input type="text" class="form-control" id="edit_ang_bai" name="ang_bai" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_ang_kampus" class="form-label">Angkatan Kampus</label>
                                <input type="text" class="form-control" id="edit_ang_kampus" name="ang_kampus" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_prodi" class="form-label">Prodi</label>
                                <input type="text" class="form-control" id="edit_prodi" name="prodi" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_fakultas" class="form-label">Fakultas</label>
                                <input type="text" class="form-control" id="edit_fakultas" name="fakultas" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="edit_jabatan" name="jabatan" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_anggota" class="btn btn-primary">Simpan</button>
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
        function openEditModal(id, nama, nim, tgl_lahir, alamat, asal_kota, ang_bai, ang_kampus, prodi, fakultas, jabatan) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_nim').value = nim;
            document.getElementById('edit_tgl_lahir').value = tgl_lahir;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('edit_asal_kota').value = asal_kota;
            document.getElementById('edit_ang_bai').value = ang_bai;
            document.getElementById('edit_ang_kampus').value = ang_kampus;
            document.getElementById('edit_prodi').value = prodi;
            document.getElementById('edit_fakultas').value = fakultas;
            document.getElementById('edit_jabatan').value = jabatan;
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'manage_anggota.php?delete_id=' + id;
                }
            });
        }
        </script>
    </body>
</html>
