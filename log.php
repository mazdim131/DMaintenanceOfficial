<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="global.css">
</head>

<body>
    <form method="post">
        <navbar>
            <nav class="navbar bg-body-tertiary">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">DMaintenance Official</span>
                </div>
            </nav>
        </navbar>

        <content>
            <div class="container_login">
                <h1>Login</h1>
                <p>Untuk melanjutkan aktifitas</p>
                <hr />
                <div class="form-floating mb-2">
                    <input type="email" class="form-control" name="email" placeholder="name@example.com">
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating">
                    <input type="password" class="form-control" name="password" placeholder="Password"><br>
                    <label for="floatingPassword">Password</label>
                </div>

                <button type="submit" name="btn_log">Masuk</button>

                <?php

                $hostname = "Localhost";
                $username = "root";
                $password = "";
                $database_name = "dimas";

                $conn = mysqli_connect($hostname, $username, $password, $database_name);

                if ($conn->connect_error) {
                    echo "<script>alert('Koneksi database tidak ditemukan!');</script>";
                    echo die("Error!");
                } else {
                    echo "<script>console.log('Database ready!');</script>";
                }

                if (isset($_POST['btn_log'])) {
                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    $sql = "SELECT * FROM `official` WHERE email = '$email' AND password = '$password'";

                    $result = $conn->query($sql);

                    if($result->num_rows > 0) {
                        $data = $result->fetch_assoc();
                        $true_message = "Sesi Login Berhasil!";
                        echo "<script>alert('$true_message'); window.location.href = 'index.php';</script>";
                    } else {
                        $false_message = "Sesi Login Gagal!";
                        echo "<script>alert('$false_message'); window.location.href = 'log.php';</script>";
                    }
                }
                ?>
            </div>
        </content>
        <footer></footer>
    </form>
</body>

</html>