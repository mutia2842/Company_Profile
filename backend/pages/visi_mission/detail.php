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
                <h5>Detail Data Visi_mision</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../actions/visi_mission/show.php';
                ?>
                <form action="../../actions/visi_mission/store.php" method="POST" enctype="multipart/form-data">



                    <div class="mb-3">
                        <label for="categoryInput" class="form-label">Kategori</label>
                        <input type="text" class="form-control" value="<?= $visi_mission->category ?>" disabled>
                    </div>



                    <div class="mb-3">
                        <label for="textInput" class="form-label">Text</label>
                        <textarea type="text" class="form-control"
                            rows="5" disabled><?= $visi_mission->text ?></textarea>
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