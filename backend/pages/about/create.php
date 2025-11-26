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
                <h5>Tambah Data About</h5>
            </div>
            <div class="card-body">

                <form action="../../actions/about/store.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="school_nameInput" class="form-label">Nama Sekolah</label>
                        <input type="text" name="school_name" class="form-control" id="school_nameInput" placeholder="Masukan Nama Sekolah..." required>
                    </div>

                    <div class="mb-3">
                        <label for="school_taglineInput" class="form-label">Slogan Sekolah</label>
                        <input type="text" name="school_tagline" class="form-control" id="school_taglineInput" placeholder="Masukan Slagon Sekolah..." required>
                    </div>

                    <div class="mb-3">
                        <label for="school_descriptionInput" class="form-label">Deskripsi Sekolah</label>
                        <textarea name="school_description" id="school_descriptionInput" class="form-control" placeholder="Masukan Deskripsi Sekolah" rows="5"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="sinceInput" class="form-label">Sejak</label>
                        <input type="date" name="since" class="form-control" id="sinceInput" placeholder="Masukan Sejak..." required>
                    </div>

                    <div class="mb-3">
                        <label for="alamatInput" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamatInput" class="form-control" placeholder="Masukan Alamat" rows="5"></textarea>
                    </div>


                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/about/" alt="">
                        <label for="school_logoInput" class="form-label">Pilih Gambar</label>
                        <input type="file" name="school_logo" class="form-control" id="school_logoInput">
                    </div>

                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/about/" alt="">
                        <label for="school_bannerInput" class="form-label">Pilih Gambar</label>
                        <input type="file" name="school_banner" class="form-control" id="school_bannerInput">
                    </div>

                    <button type="submit" class="btn btn-success" name="tombol">Tambah</button>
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