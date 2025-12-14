<?php

    include '../function/function.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="../css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/upload.css">
    <link rel="stylesheet" href="icon/font/bootstrap-icons.min.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body>

    <div class="container-fluid">
        <h2>
            Upload Foto
        </h2>
        <form action="upload.php" class="w-75 h-50" method="post" enctype="multipart/form-data">
            <div class="form-control">
                <label>Masukan Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <br>
             <div class="form-floating">
                <input type="text" name="keterangan" class="form-control">
                <label>keterangan</label>
            </div>
            <br>
             <div class="form-floating">
                <input type="text" name="deskripsi" class="form-control">
                <label>deskripsi</label>
            </div>
            <br>
            <div class="button">
                <button type="submit" name="kirim" class="btn btn-primary">kirim</button>
                <button type="reset" class="btn btn-danger">batal</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>