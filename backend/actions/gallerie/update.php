<?php
include '../../app.php';
include './show.php';


if (isset($_POST['tombol'])) {
    $description = escapeString($_POST['description']);

    $imageNew = $gallerie->image;
    $storages = "../../../storages/gallerie/";

    // cek apakah user menguplod gambar baru 
    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($gallerie->image) && file_exists($storages . $gallerie->image)) {
            unlink($storages . $gallerie->image);
        }

        //  simpan gambar baru
        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE galleries SET  description='$description', image='$imageNew' WHERE id='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/gallerie/index.php';
                </script>
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/gallerie/create.php';
                </script>
            ";
    }
}
