<?php
include '../../app.php';
include './show.php';


if (isset($_POST['tombol'])) {
    $headmaster_name = escapeString($_POST['headmaster_name']);
    $headmaster_description = escapeString($_POST['headmaster_description']);

    $imageNew = $headmaster->headmaster_photo;
    $storages = "../../../storages/headmaster/";

    // cek apakah user menguplod gambar baru 
    if (!empty($_FILES['headmaster_photo']['tmp_name'])) {
        $imageOld = $_FILES['headmaster_photo']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($headmaster->headmaster_photo) && file_exists($storages . $headmaster->headmaster_photo)) {
            unlink($storages . $headmaster->headmaster_photo);
        }

        //  simpan gambar baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE headmasters SET  headmaster_name='$headmaster_name', headmaster_description='$headmaster_description', headmaster_photo='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/headmaster/index.php';
                </script>
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/headmaster/create.php';
                </script>
            ";
    }
}
