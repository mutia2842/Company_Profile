<!-- Cooperation Section -->
<section id="cooperation" class="py-5">

    <div class="container py-5" data-aos="fade-up" data-aos-delay="100">
        <h3 class="section-heading text-center fw-bold mb-5" style="color: #2f506c;">
            KERJA SAMA
        </h3>


        <!-- Wrapper untuk scroll horizontal -->
        <div class="d-flex flex-nowrap overflow-auto gap-4 pb-3">

            <?php
            $qcooperation = "SELECT * FROM cooperations";
            $resultcooperation = mysqli_query($connect, $qcooperation) or die(mysqli_error($connect));

            while ($item = $resultcooperation->fetch_object()) {
                echo '
                <div class="card shadow-sm text-center p-3 flex-shrink-0" style="width:180px;">
                    <a href="' . htmlspecialchars($item->link) . '" target="_blank">
                        <img src="../storages/cooperation/' . htmlspecialchars($item->image) . '" 
                             class="img-fluid mx-auto d-block" 
                             style="max-height:100px; object-fit:contain;" 
                             alt="' . htmlspecialchars($item->link ?? 'Logo') . '">
                    </a>
                </div>';
            }
            ?>

        </div>

    </div>
</section>
<!-- /Cooperation Section -->