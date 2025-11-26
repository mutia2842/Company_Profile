<footer id="footer" class="footer dark-background">
    <div class="container">
        <h3 class="sitename">Socialmedia</h3>

        <?php
        $qSocial_media = "SELECT * FROM social_media LIMIT 3";
        $resultSocial_media = mysqli_query($connect, $qSocial_media) or die(mysqli_error($connect));
        ?>
        <div class="social-icons">
            <?php
            while ($item = $resultSocial_media->fetch_object()):
            ?>
                <a href="<?= $item->link_url ?>" target="_blank">
                    <img src="../storages/social_media/<?= $item->icon; ?>" alt="<?= $item->icon; ?>" class="social-icon-img" style=" width: 40px; height:40px; border-radius: 50%;">
                </a></li>
            <?php endwhile; ?>
        </div>
        <div class="container">
            <div class="copyright">
                <span>Copyright</span> <strong class="px-1 sitename">2025</strong>
            </div>
            <div class="credits">

                Designed by Mutia <a href="https://smkn1sanden.sch.id/index.php/routing/index">SMKN 1 SANDEN</a>
            </div>
        </div>
    </div>
</footer>