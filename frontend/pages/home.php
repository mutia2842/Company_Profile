<?php
$qAbout = mysqli_query($connect, "SELECT * FROM abouts LIMIT 1");
?>


<?php while ($about = mysqli_fetch_assoc($qAbout)) : ?>
    <section id="hero" class="hero section dark-background"
        style="background-image: url('../storages/about/<?= $about['school_banner'] ?>'); 
           background-size: cover; 
           background-position: center; 
           width: 100%; 
           height: 100vh;">

        <div class="container d-flex flex-column align-items-center justify-content-center text-center h-100">
            <h2 class="text-white" data-aos="fade-up"><?= $about['school_name'] ?></h2>
            <p class="text-white" data-aos="fade-up" data-aos-delay="200"><?= $about['school_tagline'] ?></p>


            <p id="clock" class="text-white fs-4 mt-3" data-aos="fade-up" data-aos-delay="400"></p>
        </div>
    </section>
<?php endwhile; ?>



<script>
    function updateClock() {
        const now = new Date();

        // ambil jam menit detik
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');
        let seconds = String(now.getSeconds()).padStart(2, '0');

        // ambil tanggal bulan tahun
        let day = String(now.getDate()).padStart(2, '0');
        let month = now.toLocaleString('id-ID', {
            month: 'long'
        }); // contoh: Januari, Februari
        let year = now.getFullYear();

        // gabungkan
        let dateString = day + " " + month + " " + year;
        let timeString = hours + ":" + minutes + ":" + seconds;

        document.getElementById('clock').innerText = dateString + " | " + timeString;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>