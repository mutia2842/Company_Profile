<?php
include '../../app.php';



if (isset($_POST['tombol'])) {
    $contact = escapeString($_POST['contact']);
    $link_url = escapeString($_POST['link_url']);

    $imgOld = $_FILES['img']['tmp_name'];
    $imgNew = time() . '.png';


    $storages = "../../../storages/contact/";

   
       
        //  simpan gambar baru
        if (move_uploaded_file($imgOld, $storages . $imgNew)) {
    

    $qUpdate = "UPDATE contacts SET  contact='$contact', link_url='$link_url', img='$imgNew' WHERE id='$id'";

         mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    
        echo "
                <script>
                    alert('Data Berhasil Diubah');
                    window.location.href='../../pages/contact/index.php';
                </script>
            ";
    } else {
        echo "
                <script>
                    alert('Data Gagal Diubah');
                    window.location.href='../../pages/contact/create.php';
                </script>
            ";
    }
}
