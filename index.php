<?php
$menu = (isset($_GET['menu'])) ? $_GET['menu'] : "home";

$halaman_terdaftar = ['home', 'offakun', 'offmarketplace', 'offservice', 'offugd', 'offkeluhan', 'offjob'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.DMaintenance(Official).</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <form method="post">
        <navbar>
            <nav class="navbar bg-body-tertiary fixed-top">
                <div class="container-fluid">
                    <a class="navbar-brand" href="index.php">DMaintenance Official</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Tools Bar</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="index.php?menu=home">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?menu=offkeluhan">Keluhan-Message</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        View Order
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="index.php?menu=offakun">Akun</a></li>
                                        <li><a class="dropdown-item" href="index.php?menu=offservice">Service</a></li>
                                        <li><a class="dropdown-item" href="index.php?menu=offmarketplace">Marketplace</a></li>
                                        <li><a class="dropdown-item" href="index.php?menu=offugd">Unit Gawat Darurat</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="">Input-Job</a></li>
                                    </ul>
                                </li>
                            </ul>
                            <form class="d-flex mt-3" role="search">
                                <input id="search_input" class="form-control me-2" type="search" placeholder="Search" aria-label="Search" /><br>
                                <button class="btn btn-outline-success" type="submit" onclick="btnsearch()">Search</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        </navbar>

        <content>
            <?php
            if (in_array($menu, $halaman_terdaftar)) {
                include "page/$menu.php";
            } else {
                echo "<script>alert('Halaman tidak terdaftar/tidak ada!');</script>";
            }
            ?>
        </content>
        <footer></footer>
    </form>
</body>

</html>