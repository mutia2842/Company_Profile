<?php
$qAbout  = "SELECT * FROM abouts LIMIT 1";
$resultabout = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
?>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">
            <?php while ($item = $resultabout->fetch_object()) : ?>
                <a href="#" class="logo d-flex align-items-center me-auto me-xl-0">
                    <img src="../storages/about/<?= $item->school_logo ?>" alt="" style="height:40px; margin-right:10px;">
                    <h1 class="sitename m-0">SMKN 1 SANDEN</h1>
                </a>
            <?php endwhile; ?>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">BERANDA</a></li>


                    <li class="dropdown"><a href="#"><span>TENTANG KAMI</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#about">TENTANG SEKOLAH</a></li>
                            <li><a href="#headmaster">KEPALA SEKOLAH</a></li>
                            <li><a href="#major">JURUSAN</a></li>
                            <li><a href="#teacher">GURU</a></li>

                        </ul>
                    </li>
                    <li><a href="#blog">ARTIKEL</a></li>
                    <li><a href="#cooperation">KERJA SAMA</a></li>
                    <li><a href="#message">PESAN</a></li>
                    <li><a href="#contact">KONTAK</a></li>

                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <style>
        /* Hilangkan underline pada semua link navbar */
        #navmenu a {
            text-decoration: none !important;
        }

        #navmenu a:hover {
            text-decoration: none !important;
        }

        #navmenu a.active {
            color: #29f1a8ff;
            font-weight: bold;
        }

        /* Hilangkan underline pada logo (nama SMK + gambar) */
        .logo {
            text-decoration: none !important;
            color: inherit !important;
        }

        .logo h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: white;
            /* bisa diganti sesuai tema */
        }
    </style>