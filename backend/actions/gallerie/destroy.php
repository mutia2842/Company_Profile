<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/gallerie";

// Hpus gambar lama jika ada
if (!empty($gallerie->image) && file_exists($storages . $gallerie->image)) {
    unlink($storages . $gallerie->image);
}

// hapus data
$qDelete = "DELETE FROM galleries WHERE id = '$gallerie->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//  cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/gallerie/index.php';
                </script>
            ";
} else {
    echo "
                <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/gallerie/index.php';
                </script>
            ";
}
