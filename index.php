<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/tampilan.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body>
<style>
    main{
    width: 100%;
    height: 100vh;
    box-sizing: border-box;
}
.container{
    display: flex;
    justify-content: center;
    text-align: center;
    align-items: center;
    flex-direction: column;
    margin-top: 100px;
    margin-bottom: 100px;
    gap: 20px;
}
.judul{
    width: 300px;
    font-size: 2em;
    font-weight: 900;
}
.sub-judul{
    width: 300px;
    font-weight: 300;
    font-size: 20px;
}
footer{
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: absolute;
    top: 100%;
    width: 100%;
    height: 350px;
    background-color: rgb(4, 0, 255);
}
.footer{
    display: flex;
    justify-content: space-between;
}
footer ul{
    text-transform: capitalize;
    list-style: none;
    padding: 10px 10px;
}
footer ul li{
    margin-top: 2em;
    color: white;
}
</style>
    <header>
        <nav>
            <li class="bg bg-primary d-flex gap-5 px-4 py-4" style="justify-content: end;">
                <a href="#" class="text-light" style="text-decoration: none;">Home</a>
                <a href="#" class="text-light" style="text-decoration: none;">About</a>
                <a href="#" class="text-light" style="text-decoration: none;">Contact</a>
                <a href="#" class="text-light" style="text-decoration: none;">Skils</a>
                <a href="#" class="text-light" style="text-decoration: none;">Footer</a>
            </li>
            <div class="px-4 py-4 d-flex gap-3" style="justify-content: end;">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-danger">Register +</a>
                <input type="text" class="form-control" style="width: 250px;" placeholder="cari...">
                <button type="submit" class="btn btn-outline-info">cari</button>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="judul">
                 Selamat Datang Di Galeri Foto
            </div>
            <div class="sub-judul">
                 Disini Anda Dapat Mengupload, mencari, dan melihat-lihat semua jenis foto! 
            </div>
        </div>
        <footer>
            <div class="footer d-flex">
                <ul>
                    <small class="text-white fs-5" style="font-weight: 800;">Deskripsi</small>
                    <li>nama Aps: Galeri Foto</li>
                    <li>nama pengembang: =_=</li>
                    <li>alasan dibuat: karena gabut</li>
                </ul>
                <ul>
                    <small class="text-white fs-5" style="font-weight: 800;">Keterangan</small>
                    <li>Aplikasi Ringan</li>
                    <li>Mudah digunakan</li>
                    <li>Simpel</li>
                </ul>
                <ul>
                    <small class="text-white fs-5" style="font-weight: 800;">Sosial media</small>
                    <li>Tik Tok</li>
                    <li>Instagram</li>
                    <li>X</li>
                </ul>
            </div>
            <h3 class="text-white fs-5 ">
                &copy;ASET XII RPL-2
            </h3>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>