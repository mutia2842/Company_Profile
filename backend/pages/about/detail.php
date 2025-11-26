<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Detail Data About</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/about/show.php';
                ?>
                <form>
                    <div class="mb-3">
                        <label for="school_nameInput" class="form-label">Nama Sekolah</label>
                        <input type="text" class="form-control" value="<?= $about->school_name ?>" disabled>
                    </div>





                    <div class="mb-3">
                        <label for="school_taglineInput" class="form-label">Slogan Sekolah</label>
                        <input type="text" name="scholl_tagline" id="school_tagline" class="form-control" value="<?= $about->school_tagline ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="school_descriptionInput" class="form-label">Deskripsi Sekolah</label>
                        <textarea name="school_description" id="school_description" class="form-control"
                            rows="5" disabled><?= $about->school_description ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="sinceInput" class="form-label">Sejak</label>
                        <input type="dete" name="since" id="since" class="form-control" value="<?= $about->since ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="alamatInput" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamatInput" class="form-control"
                            rows="5" disabled><?= $about->alamat ?></textarea>
                    </div>

                    <div class="mb-3">
                        <h6>Gambar</h6>
                        <img class="w-25" src="../../../storages/about/<?= $about->school_logo ?>" alt="">
                    </div>

                    <div class="mb-3">
                        <h6>Gambar</h6>
                        <img class="w-25" src="../../../storages/about/<?= $about->school_banner ?>" alt="">
                    </div>



                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>