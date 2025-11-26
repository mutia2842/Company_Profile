<?php

$qBlog = "SELECT * FROM blogs LIMIT 3";
$resultBlog = mysqli_query($connect, $qBlog) or die(mysqli_error($connect));
?>

<!-- Blog Section -->
<section id="blog" class="recent-posts section ">

    <!-- Section Title -->

    <!-- End Section Title -->

    <div class="container">
        <div class="container section-title " data-aos="fade-up">
            <h2 class="text">Artikel</h2>
        </div>
        <div class="row g-4"> <!-- g-4 kasih jarak antar card -->

            <?php while ($item = $resultBlog->fetch_object()) : ?>
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0">
                        <a href="./pages/detail/blog.php?id=<?= $item->id ?>" class="blog-link position-relative">
                            <img src="../storages/blog/<?= $item->image; ?>"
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

    <div class="text-center mt-5">
        <a href="./pages/detail/allBlog.php" class="btn btn-success">Lihat Semua</a>
    </div>

</section>
<!-- End Blog Section -->

<style>
    /* Hilangkan underline pada semua link di bagian major */
    .blog-link {
        text-decoration: none !important;
        color: inherit !important;
    }

    .blog-link:hover .card-title {
        color: #0dfdadff;
        /* ganti warna saat hover kalau mau */
    }
</style>