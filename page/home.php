<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/home.css">
</head>

<body>
    <form method="post" action="index.php?menu=offugd">
        <div class="container_ugd">
            <h2>View-UGD</h2>
            <p>Lihat data user PENDAFTARAN UNIT GAWAT DARURAT</p>
            <button type="submit" name="btn_offugd" onclick="offugd()">Masuk</button>
            <script>
                function offugd() {
                    alert("Selamat datang di halaman VIEW-UGD")
                }
            </script>
        </div>
    </form>

    <form method="post" action="index.php?menu=offservice">
        <div class="container_dashboard">
            <h2>View-Service</h2>
            <p>Lihat data user PENDAFTARAN SERVICE</p>
            <button type="submit" name="btn_offservice" onclick="offservice()">Masuk</button>
            <script>
                function offservice() {
                    alert("Selamat datang di halaman VIEW-SERVICE")
                }
            </script>
        </div>
    </form>

    <form method="post" action="index.php?menu=offkeluhan">
        <div class="container_keluhan">
            <h2>View-Keluhan</h2>
            <p>Lihat data user PELAPORAN KELUHAN</p>
            <button type="submit" name="btn_offkeluhan" onclick="offkeluhan()">Masuk</button>
            <script>
                function offkeluhan() {
                    alert("Selamat datang di halaman VIEW-KELUHAN")
                }
            </script>
        </div>
    </form>

    <form method="post" action="index.php?menu=offmarketplace">
        <div class="container_marketplace">
            <h2>View-Marketplace</h2>
            <p>Lihat data user PEMBELIAN ITEM MARKETPLACE</p>
            <button type="submit" name="btn_offmarketplace" onclick="offmarketplace()">Masuk</button>
            <script>
                function offmarketplace() {
                    alert("Selamat datang di halaman VIEW-MARKETPLACE")
                }
            </script>
        </div>
    </form>

    <form method="post" action="index.php?menu=offjob">
        <div class="container_job">
            <h2>Input-Newjob</h2>
            <p>Masukkan jenis job baru yang dibutuhkan</p>
            <button type="submit" name="btn_job" onclick="offjob()">Masuk</button>
            <script>
                function offjob() {
                    alert("Selamat datang di halaman VIEW-JOB")
                }
            </script>
        </div>
    </form>

    <form method="post" action="index.php?menu=offakun">
        <div class="container_akun">
            <h2>View-Akun</h2>
            <p>Lihat data user REGISTER AKUN</p>
            <button type="submit" name="btn_offakun" onclick="offakun()">Masuk</button>
            <script>
                function offakun() {
                    alert("Selamat datang di halaman VIEW-AKUN")
                }
            </script>
        </div>
    </form>
    </form>
</body>

</html>