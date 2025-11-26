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
                <h5>Detail Data Gallerie</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/gallerie/show.php';
                ?>
                <form action="../../actions/gallerie/store.php" method="POST" enctype="multipart/form-data">



                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="5" disabled><?= $gallerie->description ?>"></textarea>
                    </div>


                    <div class="mb-3">
                        <h6>Gambar</h6>
                        <img class="w-25" src="../../../storages/gallerie/<?= $gallerie->image ?>" alt="">
                    </div>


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