<?php
$qAbout  = "SELECT * FROM abouts LIMIT 1";
$resultabout = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
?>
<section id="about" class="about section">



    <div class="container">
        <div class="container section-title " data-aos="fade-up">
            <h2 class="text">Tentang Sekolah</h2>
        </div>
        <div class="row gy-4">

            <?php while ($item = $resultabout->fetch_object()): ?>
                <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                    <h1><?= $item->school_name ?></h1>


                    <ul>
                        <li> <span><?= $item->school_description ?></span></li>
                        <li> <span><?= $item->school_tagline ?></span></li>
                        <li> <span><?= $item->since ?></span></li>
                        <li> <span><?= $item->alamat ?></span></li>
                    </ul>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <img src="../storages/about/<?= $item->school_banner ?>"
                        alt="Banner <?= $item->school_name ?>"
                        class="img-fluid rounded shadow banner-photo">
                </div>

        </div>
    <?php endwhile; ?>
    </div>

</section><!-- /About Section -->