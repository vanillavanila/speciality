<?php

session_start();    
$konek = mysqli_connect("localhost","root","","latihan_ukk");


if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['kirim'])){
    $keterangan = mysqli_real_escape_string($konek, $_POST['keterangan']);
    $deskripsi = mysqli_real_escape_string($konek, $_POST['deskripsi']);

    $id_user = $_SESSION['id_user']; // <--- ambil id user

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $error = $_FILES['foto']['error'];

    $ekstensiFoto = explode('.', $foto);
    $ekstensiFoto = end($ekstensiFoto);

    $namaFoto = uniqid() . '.' . $ekstensiFoto;

    move_uploaded_file($tmp,'../fotoUpload/' .$namaFoto);

    // TAMBAHKAN id_user DI SINI
$query = "INSERT INTO file (foto, keterangan, deskripsi, id_user) 
          VALUES ('$namaFoto', '$keterangan', '$deskripsi', '$id_user')";
mysqli_query($konek, $query);

    echo '
    <script>
        alert("foto berhasil diupload");
        window.location.href="../content/upload.php";
    </script>
    ';
    exit();
}

mysqli_close($konek);

?>

