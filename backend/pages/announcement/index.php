<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qAnnouncements = "SELECT * FROM announcements";
$result = mysqli_query($connect, $qAnnouncements) or die(mysqli_error($connect));
?>


<!-- content -->

<div class="row">

    <div class="col-12 ">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Tabel Announcement</h5>
                <a href="./create.php" class="btn btn-primary">Tambah</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($item = $result->fetch_object()):
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <img src="../../../storages/announcement/<?= $item->announcement_image ?>" alt="Gambar" width="100"
                                            height="100">
                                    </td>
                                    <td>
                                        <?= substr(strip_tags($item->announcement_title), 0, 20) ?>...
                                    </td>
                                    <td>
                                        <?= substr(strip_tags($item->announcement_description), 0, 20) ?>...
                                    </td>


                                    <td>
                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success">Detail</a>
                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning">Edit</a>
                                        <a href="../../actions/announcement/destroy.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>