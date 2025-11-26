<?php
$qMajor = "SELECT * FROM majors LIMIT 3";
$resultMajor = mysqli_query($connect, $qMajor) or die(mysqli_error($connect));
?>

<!-- Major Section -->
<section id="major" class="recent-posts section ">

    <!-- Section Title -->

    <!-- End Section Title -->

    <div class="container">
        <div class="container section-title " data-aos="fade-up">
            <h2 class="text">Jurusan</h2>
        </div>
        <div class="row gy-4">

            <?php while ($item = $resultMajor->fetch_object()) : ?>

                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0">

                        <a href="./pages/detail/major.php?id=<?= $item->id ?>" class="major-link position-relative text-decoration-none">
                            <img src="../storages/major/<?= $item->major_image; ?>"
                                class="card-img-top"
                                alt="<?= $item->major_name; ?>"
                                style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= $item->major_name; ?></h5>
                                <p class="fw-bold mb-1"><?= $item->head ?></p>
                                <p class="card-text text-muted">
                                    <?= substr($item->major_description, 0, 100); ?>...
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    </div>

    <!-- Tombol Lihat Semua -->
    <div class="text-center mt-5">
        <a href="./pages/detail/allMajor.php" class="btn btn-success">Lihat Semua</a>
    </div>

</section>
<!-- End Major Section -->

<style>
    /* Hilangkan underline pada semua link di bagian major */
    .major-link {
        text-decoration: none !important;
        color: inherit !important;
    }

    .major-link:hover .card-title {
        color: #0dfdadff;
        /* ganti warna saat hover kalau mau */
    }
</style>