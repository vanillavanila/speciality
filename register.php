<?php

    session_start();

    $konek = mysqli_connect("localhost","root","","latihan_ukk");

    if(isset($_POST['register'])){
        $username = mysqli_real_escape_string($konek, $_POST['username']);
        $password = mysqli_real_escape_string($konek, $_POST['password']);

        $cek_user = "SELECT * FROM user WHERE username = '$username' and password = '$password'";
        $cek_hasil = mysqli_query($konek,$cek_user);

        if(mysqli_num_rows($cek_hasil) > 0){
            echo '
                <script>
                    alert("username sudah terpakai!!")
                    window.location.href="./register.php"
                </script>
            ';
        }else{
            $query = "INSERT INTO user (username,password) VALUES ('$username','$password')";
            $masuk = mysqli_query($konek,$query);

            echo '
                 <script>
                    alert("anda berhasil membuat akun!")
                     window.location.href="./login.php"
                </script>
            ';
        }
        exit();
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/tampilan.css">
    <link rel="stylesheet" href="css/register.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body>

    <main>
        <form action="register.php" method="post">
            <br>
            <h3>Registrasi</h3>
            <hr>
            <div class="form-floating" style="margin-left: 80px;">
                <input type="text" name="username" class="form-control w-75" placeholder="masukan username akun...">
                <label for="">username</label>
            </div>
            <br>
             <div class="form-floating" style="margin-left: 80px;">
                <input type="text" name="password" class="form-control w-75" placeholder="masukan password akun...">
                <label for="">password</label>
            </div>
            <br>
            <br>    
            <div>
                <button class="btn btn-primary me-5" type="submit" name="register">Rrgister</button>
                <button class="btn btn-danger" type="reset" name="batal">Batal</button>
            </div>
            <br>
            <div>
                <a href="login.php">Sudah Punya Akun?</a>
            </div>
        </form>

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