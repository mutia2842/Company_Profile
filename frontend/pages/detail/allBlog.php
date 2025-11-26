<?php
include '../../../config/connection.php';
include '../../../config/escapeString.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Project</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="icon" href="../../templates_user/assets/img/logosmk.png" type="image/logosmk.png">
</head>

<body>
    <?php
    $qBlog = "SELECT * FROM blogs";
    $resultBlog = mysqli_query($connect, $qBlog) or die(mysqli_error($connect));
    ?>

    <section id="blog" class="recent-posts section py-5">

        <!-- Section Title -->
        <div class="container section-title mb-5" data-aos="fade-up">
            <h2 class="text">Blog</h2>
        </div>
        <!-- End Section Title -->

        <div class="container">
            <div class="row g-4"> <!-- g-4 kasih jarak antar card -->

                <?php while ($item = $resultBlog->fetch_object()) : ?>
                    <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="card h-100 shadow-sm border-0">
                            <a href="blog.php?id=<?= $item->id ?>" class="blog-link position-relative">
                                <img src="../../../storages/blog/<?= $item->image; ?>"
                                    class="card-img-top"
                                    alt="<?= $item->title; ?>"
                                    style="height: 220px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= $item->title; ?></h5>

                                    <p class="card-text text-muted">
                                        <?= substr($item->content, 0, 100); ?>...
                                    </p>
                            </a>
                        </div>
                    </div>

            </div>
        <?php endwhile; ?>

        <div class="text-center ">
            <a href="../../index.php#blog" class="btn btn-success mt-3">
                Kembali

            </a>
        </div>
        </div>
    </section>

    <!-- CSS -->
    <style>
        /* Link Blog (supaya seluruh card klik) */
        .blog-post-link {
            text-decoration: none;
            color: inherit;
        }

        /* Box Blog */
        .blog-post {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .blog-post:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        /* Gambar */
        .blog-post img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 4px solid #eee;
        }

        /* Tag */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e74c3c;
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            position: absolute;
            top: 15px;
            left: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            z-index: 2;
        }

        .tag i {
            font-size: 16px;
        }

        /* Content */
        .blog-post .content {
            padding: 15px;
            text-align: left;
        }

        .blog-post .content p {
            font-size: 14px;
            color: #555;
            margin-bottom: 0;
        }

        /* Meta Info */
        .blog-post .content .meta {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            color: #777;
            margin-bottom: 8px;
        }

        .blog-post .content .meta i {
            color: #3498db;
            font-size: 16px;
        }
    </style>

    <style>
        /* Hilangkan underline pada semua link di bagian major */
        .blog-link {
            text-decoration: none !important;
            color: inherit !important;
        }

        .blog-link:hover .card-title {
            color: #0dfda9ff;
            /* ganti warna saat hover kalau mau */
        }
    </style>

    <!-- Boxicons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</body>

</html>