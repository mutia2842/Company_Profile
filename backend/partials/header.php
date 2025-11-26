 <?php
    session_start();
    include '../../app.php';

    //mengecek apakah user sudah login
    if (!isset($_SESSION['email'])) {
        echo "
             <script>
                alert('Anda harus login dahulu');
                window.location.href='../auth/login.php';
             </script>
        ";
    }
    ?>

 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="utf-8" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />
     <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
     <meta name="description" content="" />
     <meta name="author" content="" />
     <title>SMKN 1 SANDEN</title>
     <!-- loader-->
     <link href="../../templates_admin/assets/css/pace.min.css" rel="stylesheet" />
     <script src="../../templates_admin/assets/css/js/pace.min.js"></script>
     <!--favicon-->
     <link rel="icon" href="../../templates_admin/assets/images/logosmk.png" type="image/logosmk.png">
     <!-- Vector CSS -->
     <link href="../../templates_user/assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
     <!-- simplebar CSS-->
     <link href="../../templates_user/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
     <!-- Bootstrap core CSS-->
     <link href="../../templates_admin/assets/css/bootstrap.min.css" rel="stylesheet" />
     <!-- animate CSS-->
     <link href="../../templates_admin/assets/css/animate.css" rel="stylesheet" type="text/css" />
     <!-- Icons CSS-->
     <link href="../../templates_admin/assets/css/icons.css" rel="stylesheet" type="text/css" />
     <!-- Sidebar CSS-->
     <link href="../../templates_admin/assets/css/sidebar-menu.css" rel="stylesheet" />
     <!-- Custom Style-->
     <link href="../../templates_admin/assets/css/app-style.css" rel="stylesheet" />

 </head>