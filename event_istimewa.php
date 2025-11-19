<?php
include 'koneksi.php';

if (koneksiDB()->connect_error) {
    die("Koneksi gagal: " . koneksiDB()->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="description" content="Website Official Badan Amalan Islam Matholi'ul Anwar UDINUS">
        <meta name="keywords" content="HTML, CSS, JavaScript, Boostrap, PHP">
        <meta name="author" content="Kyuusha">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="img/logo bai.png" type="image/x-icon">
        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@200;300;400;500;600&display=swap" rel="stylesheet"> 
        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
        <title>BAI - Matholi'ul Anwar Udinus Senarang</title>
    </head>
    <body>
        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-5 text-center text-lg-start mb-lg-0">
                    <div class="d-flex">
                        <a class="text-muted me-4"><i class="fas fa-envelope text-secondary me-2"></i>baimatholiulanwar@gmail.com</a>
                    </div>
                </div>
                <div class="col-lg-3 row-cols-1 text-center mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="https://www.facebook.com/people/Bai-MA-Udinus/pfbid0NQrL5FoJxw5DNLrwVgtnASQaqz6qnZ6ajrnBQCdc3LdiRXPnppDz7q9rw9mscaEWl/"><i class="fab fa-facebook-f fw-normal text-secondary"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="https://www.tiktok.com/@bai.udinus"><i class="fab fa-tiktok fw-normal text-secondary"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="https://www.instagram.com/bai_udinus/"><i class="fab fa-instagram fw-normal text-secondary"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-square rounded-circle" href="https://www.youtube.com/@baimatholiulanwar1385"><i class="fab fa-youtube fw-normal text-secondary"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a href="https://wa.me/6285945185763" class="text-muted me-0"><i class="fas fa-phone-alt text-secondary me-2"></i>+62 859-4518-5763</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar p-0">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h5 class="display-12 text-secondary m-0"><img src="img/logo bai.png" class="img-fluid" alt="">BAI - Matholi'ul Anwar UDINUS</h5>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.html#home" class="nav-item nav-link active">Home</a>
                        <a href="index.html#tentang" class="nav-item nav-link">Tentang Kami</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link" data-bs-toggle="dropdown"><span class="dropdown-toggle">Event</span></a>
                            <div class="dropdown-menu m-0">
                                <a href="#event" class="dropdown-item">Event Rutin</a>
                                <a href="event_istimewa.php" class="dropdown-item">Event Istimewa</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link" data-bs-toggle="dropdown"><span class="dropdown-toggle">Bidang</span></a>
                            <div class="dropdown-menu m-0">
                                <a href="bid_syiar.html" class="dropdown-item">Syiar</a>
                                <a href="bid_kader.html" class="dropdown-item">Kaderisasi</a>
                                <a href="bid_annisa.html" class="dropdown-item">Annisa</a>
                                <a href="bid_humas.html" class="dropdown-item">Humas</a>
                                <a href="bid_danus.html" class="dropdown-item">Danus</a>
                                <a href="timdk.html" class="dropdown-item">Tim DK</a>
                            </div>
                        </div>
                        <a href="index.html#kontak" class="nav-item nav-link">Kontak Kami</a>
                    </div>
                        <a href="login.php" class="btn btn-primary border-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">Login</a>
                </div>
            </nav>
        </div>
        <!-- Navbar & Hero End -->

        <div class="container mt-5">
            <div class="section-title text-center wow fadeInUp" data-wow-delay="0.1s" style="margin-bottom: 70px;">
                <div class="sub-style">
                    <h5 class="sub-title text-primary px-3">Event Istimewa</h5>
                </div>
                    <h1 class="display-6 mb-4">Daftar Event</h1>
            </div>
            <div class="row">
                <?php
                $result = koneksiDB()->query("SELECT * FROM events ORDER BY event_date DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="card mb-4 shadow text-center">
                        <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['title'] ?>">
                        <div class="card-body">
                            <!-- Judul di Tengah -->
                            <h5 class="card-title text-center text-bold"><?= $row['title'] ?></h5>
                            
                            <!-- Lokasi dan Tanggal Sebaris dengan Icon -->
                            <p class="text-muted d-flex justify-content-center align-items-center gap-2">
                            <i class="bi bi-geo-alt"></i><?= $row['location'] ?> |
                                <i class="bi bi-calendar-event-fill"></i> <?= date("d M Y", strtotime($row['event_date'])) ?>
                            </p>
                            
                            <!-- Tombol Detail di Tengah -->
                            <div class="text-center">
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">
                                    Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Modal -->
                <div class="modal fade" id="modal<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-bold text-center"><?= $row['title'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="uploads/<?= $row['image'] ?>" class="img-fluid mb-4" alt="<?= $row['title'] ?>">
                                
                                <!-- Lokasi dan Tanggal Sebaris dengan Icon -->
                                <p class="text-muted d-flex justify-content-center align-items-center gap-2">
                                    <i class="bi bi-geo-alt-fill"></i> <?= $row['location'] ?> |
                                    <i class="bi bi-calendar-event-fill"></i> <?= date("d M Y", strtotime($row['event_date'])) ?>
                                </p>
                                
                                <p><?= nl2br($row['description']) ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
            }
        } else {
            echo "<p class='text-center'>Tidak ada event.</p>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Footer Start -->
        <div id="kontak" class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Info Kontak</h4>
                            <a href=""><i class="fa fa-map-marker-alt me-2"></i> Jl. Imam Bonjol No.207, Pendrikan Kidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50131</a>
                            <a href=""><i class="fas fa-envelope me-2"></i> baimatholiulanwar@gmail.com</a>
                            <a href="https://wa.me/6281325981757"><i class="fas fa-phone me-2"></i> +62 813-2598-1757 (Ikhwan)</a>
                            <a href="https://wa.me/6285651305618"><i class="fas fa-phone me-2"></i> +62 856-5130-5618 (Akhwat)</a>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-share fa-2x text-secondary me-2"></i>
                                <a class="btn mx-1" href="https://www.facebook.com/people/Bai-MA-Udinus/pfbid0NQrL5FoJxw5DNLrwVgtnASQaqz6qnZ6ajrnBQCdc3LdiRXPnppDz7q9rw9mscaEWl/"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn mx-1" href="https://www.instagram.com/bai_udinus/"><i class="fab fa-instagram"></i></a>
                                <a class="btn mx-1" href="https://www.tiktok.com/@bai.udinus"><i class="fab fa-tiktok"></i></a>
                                <a class="btn mx-1" href="https://www.youtube.com/@baimatholiulanwar1385"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Kegiatan Rutinan</h4>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Senin Sore - Kajian Rutin Senin:</h6>
                                <p class="text-white mb-0">15.30 - 17.30 WIB</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Rabu Malam - Rutinan Rebana:</h6>
                                <p class="text-white mb-0">19.30 - 22.00 WIB</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Mentoring:</h6>
                                <p class="text-white mb-0">Flexibel Tiap Pekan</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Jum'at Pagi:</h6>
                                <p class="text-white mb-0">11.00 - 12.45 WIB</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-secondary mb-4">Bidang Kami</h4>
                            <a href="bid_syiar.html" class=""><i class="fas fa-angle-right me-2"></i> Bidang Syiar</a>
                            <a href="bid_kader.html" class=""><i class="fas fa-angle-right me-2"></i> Bidang Kaderisasi</a>
                            <a href="bid_annisa.html" class=""><i class="fas fa-angle-right me-2"></i> Bidang Annisa</a>
                            <a href="bid_humas.html" class=""><i class="fas fa-angle-right me-2"></i> Bidang Humas</a>
                            <a href="bid_danus.html" class=""><i class="fas fa-angle-right me-2"></i> Bidang Danus</a>
                            <a href="tim_dk.html" class=""><i class="fas fa-angle-right me-2"></i> Tim Dakwah Kreatif</a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item">
                            <h4 class="text-secondary mb-4">Newsletter</h4>
                            <p class="text-white mb-3">Daftar BAI untuk mendapatkan informasi terbaru dan pembaruan dari kami.</p>
                            <div class="position-relative mx-auto rounded-pill">
                                <a href="https://bit.ly/OprecBAI24" target="_blank" class="btn btn-primary rounded-pill py-2 mt-2 me-2">
                                    Daftar BAI
                                </a>                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
        
        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-md-0">
                        <span class="text-white"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>BAI - Matholi'ul Anwar UDINUS</a>, All right reserved.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-white">
                        Designed By <a class="border-bottom text-white" href="#">DK x Humas BAI</a> Distributed By <a class="border-bottom text-white" href="#">BAI UDINUS</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->

        <!-- Back to Top -->
        <a href="#home" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>   
        
        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="lib/wow/wow.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/counterup/counterup.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        
        <!-- Template Javascript -->
        <script src="js/main.js"></script>
    </body>
</html>
