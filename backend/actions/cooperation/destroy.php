<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/cooperation";

// Hpus gambar lama jika ada
if (!empty($cooperation->image) && file_exists($storages . $cooperation->image)) {
    unlink($storages . $cooperation->image);
}

// hapus data
$qDelete = "DELETE FROM cooperations WHERE id = '$cooperation->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//  cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/cooperation/index.php';
                </script>
            ";
} else {
    echo "
                <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/cooperation/index.php';
                </script>
            ";
}
