<?php
    //untuk memulai sesi$_SESSION
    session_start();

    //menghapus semu variabel sesi, artinya semua data yang ada di $_SESSION akan dihapus
    session_unset();

    //menghancurkan sesi sepenuhnya, dan sesi akan dihapus dari server
    session_destroy();

    echo "
        <script>
            alert('Berhasil Logout');
            window.location.href='../../pages/auth/login.php';
        </script>
    ";
?>