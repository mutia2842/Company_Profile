<?php
include '../config/connection.php';

// Ambil semua data teacher
$qTeacher = "SELECT * FROM teachers LIMIT 4";
$resultteacher = mysqli_query($connect, $qTeacher) or die(mysqli_error($connect));
?>

<!-- Teacher Section -->
<section id="teacher" class="recent-posts section">

    <!-- Section Title -->

    <!-- End Section Title -->

    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <h2>Guru</h2>
        </div>
        <div class="row gy-4">
            <?php while ($item = $resultteacher->fetch_object()) : ?>
                <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card shadow border-0 h-100">
                        <a href="./pages/detail/teacher.php?id=<?= $item->id ?>" class="teacher-link position-relative">
                            <img src="../storages/teacher/<?= htmlspecialchars($item->teacher_photo); ?>"
                                class="card-img-top Techer_photo"
                                alt="<?= htmlspecialchars($item->teacher_name); ?>">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= htmlspecialchars($item->teacher_name); ?></h5>
                                <p class="text-muted mb-1"><?= htmlspecialchars($item->teacher_major); ?></p>

                        </a>
                    </div>
                </div>
        </div>
    <?php endwhile; ?>
    <div class="text-center mt-5">
        <a href="./pages/detail/allTeacher.php" class="btn btn-success">Lihat Semua</a>
    </div>
    </div>
</section>
<!-- End Teacher Section -->

<style>
    /* Hilangkan underline pada semua link di bagian major */
    .teacher-link {
        text-decoration: none !important;
        color: inherit !important;
    }

    .teacher-link:hover .card-title {
        color: #0dfd99ff;
        /* ganti warna saat hover kalau mau */
    }
</style>