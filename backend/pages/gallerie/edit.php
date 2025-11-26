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
                <h5>Ubah Data Gallerie</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/gallerie/show.php';
                ?>
                <form action="../../actions/gallerie/update.php?id=<?= $gallerie->id ?>" method="POST" enctype="multipart/form-data">


                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" id="descriptionInput"
                            placeholder="Masukan deskripsi..." rows="5"><?= $gallerie->description ?></textarea>
                    </div>

                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/gallerie/<?= $gallerie->image ?>" alt="">
                        <label for="imageInput" class="form-label">pilih gambar</label>
                        <input type="file" name="image" class="form-control" id="imageInput" required>
                    </div>

                    <button type="submit" class="btn btn-success" name="tombol">Simpan</button>
                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>