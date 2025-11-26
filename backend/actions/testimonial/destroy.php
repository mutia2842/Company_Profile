<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/testimonial";

// Hpus gambar lama jika ada
if (!empty($imageNew->image) && file_exists($storages . $imageNew->image)) {
    unlink($storages . $teacher->image);
}

// hapus data
$qDelete = "DELETE FROM testimonials WHERE id = '$testimonial->id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//  cek apakah data berhasil di hapus atau tidak
if ($result) {
    echo "
                <script>
                    alert('Data Berhasil Dihapus');
                    window.location.href='../../pages/testimonial/index.php';
                </script>
            ";
} else {
    echo "
                <script>
                    alert('Data Gagal Dihapus');
                    window.location.href='../../pages/testimonial/index.php';
                </script>
            ";
}
