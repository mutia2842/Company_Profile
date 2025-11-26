<?php
$qHeadmaster = "SELECT * FROM headmasters LIMIT 1";
$resultheadmaster = mysqli_query($connect, $qHeadmaster) or die(mysqli_error($connect));
?>
<section id="headmaster" class="features section">



    <div class="container">
        <?php while ($item = $resultheadmaster->fetch_object()) : ?>
            <div class="row align-items-center gy-4">

                <div class="col-lg-6 ">
                    <div class="container section-title" data-aos="fade-up">
                        <h2 class="text">Kepala Sekolah</h2>
                    </div>


                    <h4 class="fw-bold">SAMBUTAN KEPALA SEKOLAH</h4>

                    <p><?= $item->headmaster_description ?></p>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="../storages/headmaster/<?= $item->headmaster_photo ?>"
                        alt="<?= $item->headmaster_name ?>"
                        class="img-fluid rounded shadow wave-photo"
                        style="max-width: 440px; height: auto;">
                    <h3 class="headmaster-title"><?= $item->headmaster_name ?></h3>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>