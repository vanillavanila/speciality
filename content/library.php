<?php

    session_start();

    if(!isset($_SESSION['login'])){
        header("Location:../login.php");
    }

    $conn = mysqli_connect("localhost","root","","latihan_ukk");

    $user = $_SESSION['id_user'];

    $content = mysqli_query($conn, "SELECT * FROM file WHERE id_user = $user");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan UKK</title>  
    <!-- <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/content.css"> -->
    <link rel="stylesheet" href="../global.css">
    <link rel="stylesheet" href="../icon/font/bootstrap-icons.min.css">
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
                                <a href="../content.php" class="nav-link">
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
                            <h3 class="text-danger">Foto yang sudah diupload</h3>
                        <br>
                        <?php while($data = mysqli_fetch_assoc($content)):  ?>
                        <img src="../fotoUpload/<?=$data ['foto'] ?>" alt="" width="100px" height="150px">
                        <div class="gambar d-flex flex-column">
                        <div>Keterangan: <small><?=$data['keterangan'] ?></small> </div>
                        <div>Deskripsi: <small><?=$data['deskripsi'] ?></small></div>
                        <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
    <script src="../main.js"></script>
</body>
</html>