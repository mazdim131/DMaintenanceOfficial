<?php
include "service/config.php";

if (isset($_POST['btn_inputjob'])) {
    $nama = $_POST['nama'] ?? "";
    $usia = $_POST['usia'] ?? "";
    $kelamin = $_POST['kelamin'] ?? "";
    $kontrak = $_POST['kontrak'] ?? "";
    $gaji = $_POST['gaji'] ?? "";

    $sql = "INSERT INTO `job_rekrut` (`nama`, `usia`, `kelamin`, `kontrak`, `gaji`) VALUES ('$nama', '$usia', '$kelamin', '$kontrak', '$gaji')";

    if ($conn->query($sql)) {
        $true_message = "Data berhasil tersimpan!";
        echo "<script>alert('$true_message');</script>";
    } else {
        $false_message = "Data gagal tersimpan! Periksa dan coba kembali...";
        echo "<script>alert('$false_message');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert-Job</title>
    <link rel="stylesheet" href="style/offjob.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</head>

<body>
    <form method="post">
        <div class="container_viewjob">
            <h2>View-Job</h2>
            <p>Lihat list job yang sudah masuk disini!</p>
            <table>
                <?php
                $sql_tabel_job = mysqli_query($conn, "SELECT * FROM `job_rekrut` ORDER BY 'id' DESC");

                if (! $sql_tabel_job) {
                    die('SQL Error :' . mysqli_error($conn));
                }
                $no = 1;
                ?>
                <tr>
                    <th>| No |</th>
                    <th>| Nama |</th>
                    <th>| Usia |</th>
                    <th>| Kelamin |</th>
                    <th>| Kontrak |</th>
                    <th>| Gaji |</th>
                    <th>| Aksi |</th>
                </tr>
                <?php while ($list_tabel_job = mysqli_fetch_array($sql_tabel_job)) { ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $list_tabel_job['nama']; ?></td>
                        <td><?php echo $list_tabel_job['usia']; ?></td>
                        <td><?php echo $list_tabel_job['kelamin']; ?></td>
                        <td><?php echo $list_tabel_job['kontrak']; ?></td>
                        <td><?php echo $list_tabel_job['gaji']; ?></td>
                        <td>
                            <button type="submit" class="btn_delete" name="delete_job" value="<?php echo $list_tabel_job['id'] ?>">Delete</button>
                        </td>
                    </tr>
                <?php $no++;
                } ?>
            </table>
            <?php
            if (isset($_POST['delete_job'])) {
                $id = $_POST['delete_job'];
                $sql = "DELETE * FROM `job_rekrut` WHERE id = '$id'";

                if ($conn->query($sql)) {
                    echo "<script>alert('Job berhasil dihapus!');</script>";
                } else {
                    echo "<script>alert('Job gagal dihapus! Coba kembali...');</script>";
                }
            }
            ?>
        </div>

        <div class="container_inputjob">
            <h2>Input-Job</h2>
            <p>Masukkan list job baru disini!</p>

            <input type="text" name="nama" placeholder="Masukkan nama job"><br>
            <input type="text" name="usia" placeholder="Masukkan rentang usia"><br>
            <input type="text" name="kelamin" placeholder="Masukkan jenis kelamin"><br>
            <input type="text" name="kontrak" placeholder="Masukkan rentang kontrak"><br>
            <input type="text" name="gaji" placeholder="Masukkan jumlah gaji"><br>

            <button type="submit" name="btn_inputjob">Masukkan</button>
        </div>
    </form>
</body>

</html>