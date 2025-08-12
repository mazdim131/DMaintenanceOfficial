<?php include "service/config.php" ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data-Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style/offservice.css">
</head>

<body>
    <form method="post">
        <h1>Lihat Data Pendafataran-Service</h1>
        <div class="container_offservice">
            <table>
                <?php
                $sql_tabel_offservice = mysqli_query($conn, "SELECT * FROM `tamu` ORDER BY 'id' DESC");

                if (! $sql_tabel_offservice) {
                    die('SQL Error:' . mysqli_error($conn));
                }
                $no = 1;
                ?>
                <tr>
                    <th>|No|</th>
                    <th>|Name|</th>
                    <th>|Plat|</th>
                    <th>|Motorcyle|</th>
                    <th>|Service|</th>
                    <th>|Aksi|</th>
                </tr>
                <?php while ($list_tabel_offservice = mysqli_fetch_array($sql_tabel_offservice)) { ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $list_tabel_offservice['name']; ?></td>
                        <td><?php echo $list_tabel_offservice['plat']; ?></td>
                        <td><?php echo $list_tabel_offservice['motorcyle']; ?></td>
                        <td><?php echo $list_tabel_offservice['service']; ?></td>
                        <td>
                            <button type="submit" class="" name="delete_service" value="<?php echo $list_tabel_offservice['id']; ?>">Delete</button>
                        </td>
                    </tr>
                <?php $no++;
                } ?>
            </table>
        </div>
    </form>
</body>

</html>