<?php
// Koneksi ke database
include 'koneksi.php';

if (koneksiDB()->connect_error) {
    die("Koneksi gagal: " . koneksiDB()->connect_error);
}

// Fungsi untuk menambah atau mengedit event
if (isset($_POST['save_event'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    // Upload Gambar
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "uploads/$image");
    } else {
        $image = $_POST['old_image'];
    }

    // Jika ID ada, update event, jika tidak, tambahkan event baru
    if ($id) {
        $sql = "UPDATE events SET title='$title', description='$description', event_date='$event_date', location='$location', image='$image' WHERE id='$id'";
    } else {
        $sql = "INSERT INTO events (title, description, event_date, location, image) VALUES ('$title', '$description', '$event_date', '$location', '$image')";
    }

    if (koneksiDB()->query($sql)) {
        header('Location: manage_event_istimewa.php');
    } else {
        echo "Gagal menyimpan data!";
    }
}

// Fungsi untuk menghapus event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    koneksiDB()->query("DELETE FROM events WHERE id='$id'");
    header('Location: admin_event.php');
}

$result = koneksiDB()->query("SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Website Official Badan Amalan Islam Matholi'ul Anwar UDINUS">
    <meta name="keywords" content="HTML, CSS, JavaScript, Bootstrap, PHP">
    <meta name="author" content="Kyuusha">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BAI Matholi'ul Anwar UDINUS</title>    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-5">Manage Event Istimewa</h2>
    <div class="text-end mb-3 text-center justify-center">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
        Tambah Event
    </button>
</div>

    <!-- Tabel Daftar Event -->
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                <?php
                $result = koneksiDB()->query("SELECT * FROM events ORDER BY event_date DESC");
                $no = 1;
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['title'] ?></td>
                        <td><?= date("d M Y", strtotime($row['event_date'])) ?></td>
                        <td><?= $row['location'] ?></td>
                        <td><img src="uploads/<?= $row['image'] ?>" width="100" alt="No Image"></td>
                        <td>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                            onclick='setEditData(<?= json_encode($row) ?>)'>Edit</button>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $row['id'] ?>)">Hapus</button>
                        </td>
                    </tr>
                    <?php
                    
                }
                ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Event -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Tambah Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="addTitle" class="form-label">Judul Event</label>
                        <input type="text" class="form-control" name="title" id="addTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="addDescription" class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="addDescription" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addEventDate" class="form-label">Tanggal Event</label>
                        <input type="date" class="form-control" name="event_date" id="addEventDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="addLocation" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="location" id="addLocation" required>
                    </div>
                    <div class="mb-3">
                        <label for="addImage" class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="image" id="addImage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="save_event" class="btn btn-success">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Edit Event -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="eventId">
                    <input type="hidden" name="old_image" id="oldImage">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Event</label>
                        <input type="text" class="form-control" name="title" id="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="description" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="event_date" class="form-label">Tanggal Event</label>
                        <input type="date" class="form-control" name="event_date" id="eventDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="location" id="location" required>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="image" id="image">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="save_event" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setEditData(event) {
    document.getElementById('eventId').value = event.id;
    document.getElementById('title').value = event.title;
    document.getElementById('description').value = event.description;
    document.getElementById('eventDate').value = event.event_date;
    document.getElementById('location').value = event.location;
    document.getElementById('oldImage').value = event.image;
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?delete=${id}`;
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
