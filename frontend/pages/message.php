<!-- Contact Section -->
<section id="message" class="contact section light-background">



    <div class="container" data-aos="fade" data-aos-delay="100">
        <div class="container section-title" data-aos="fade-up">
            <h2>Pesan</h2>
        </div>
        <div class="row gy-4">


            <!-- Contact Form -->
            <div class="col-lg-8">
                <form action="./actions/message.php" method="POST" data-aos="fade-up" data-aos-delay="200">
                    <div class="row gy-4">

                        <div class="col-md-6">
                            <input type="text" name="name" id="name" class="form-control" placeholder="Nama" required="">
                        </div>

                        <div class="col-md-6">
                            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required="">
                        </div>

                        <div class="col-md-12">
                            <input type="phone" class="form-control" name="phone" id="phone" placeholder="No.Telepon" required="">
                        </div>

                        <div class="col-md-12">
                            <textarea class="form-control" name="message" id="message" rows="6" placeholder="Pesan" required=""></textarea>
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" name="tombol" class="btn btn-success">Kirim</button>
                        </div>
                    </div>
                </form>
            </div>

        </div><!-- End Contact Form -->

    </div>
</section>
<!-- End Contact Section -->