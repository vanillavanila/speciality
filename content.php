<?php

    $konek = mysqli_connect("localhost","root","","latihan_ukk");

    $query = " SELECT * FROM file";
    $loop = mysqli_query($konek, $query)

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan UKK</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="icon/font/bootstrap-icons.min.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body>
    <main class="main-wrap">
        <header class="main-head">
            <div class="main-nav">
                <nav class="navbar">
                    <div class="navbar-nav">
                        <div class="title">
                            <h3>
                                <i class="fa-brands fa-app-store"></i>
                                <span class="title-text">Galeri Foto</span>
                            </h3>
                        </div>
                        <ul class="nav-list">
                            <li class="nav-list-item">
                                <a href="content.php" class="nav-link">
                                    <i class="fa-solid fa-house"></i>
                                    <span class="link-text">Home</span>
                                </a>
                            </li>
                            <li class="nav-list-item">
                                <a href="./content/upload.php" class="nav-link">
                                    <i class="fa-solid fa-download"></i>
                                    <span class="link-text">Upload</span>
                                </a>
                            </li>
                            <li class="nav-list-item">
                                <a href="./content/library.php" class="nav-link">
                                    <i class="fa-brands fa-space-awesome"></i>
                                    <span class="link-text">Library</span>
                                </a>
                            </li>
                            <li class="nav-list-item">
                                <a href="#" class="nav-link">
                                    <i class="fa-solid fa-message"></i>
                                    <span class="link-text">Contact</span>
                                </a>
                            </li>
                            <li class="nav-list-item">
                                <a href="logout.php" class="nav-link">
                                    <i class="fa-solid fa-door-open"></i>
                                    <span class="link-text">Log-out</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>
        <section class="showcase">
            <div class="overlay">
                <div class="head">
                    <button class="toggler">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                </div>
                <div class="content">
                    <div class="welcome">
                        <div class="content-text">
                            <h3>Selamat datang di galeri foto</h3>
                            <p>
                                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                Rem doloribus at tenetur dolore consequatur harum! Praesentium,
                                veritatis optio nulla dicta quo veniam fugiat hic libero nam voluptatibus esse quasi earum.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
<script src="main.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script> -->
</html>