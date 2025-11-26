<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>


<div class="row">
    <div class="col-12 py-5">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center">SELAMAT DATANG</h1>
            </div>
        </div>
    </div>
</div>


<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            /* background: #e0e0e0; */
        }

        .menu-container {
            display: flex;
            gap: 20px;
            padding: 30px;
            justify-content: center;
            /* background: #f3f3f3; */
        }

        .menu-box {
            width: 120px;
            height: 120px;
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            transition: 0.3s ease;
        }

        .menu-box:hover {
            transform: scale(1.05);
            cursor: pointer;
        }


        /* Hijau */
        .menu-achievement {
            background-color: #1818bfff;
        }

        /* Biru */
        .menu-major {
            background-color: #EF6C00;
        }

        /* Oranye */
        .menu-teacher {
            background-color: #E53935;
        }


        /* Merah */

        .menu-box i {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .menu-label {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="menu-container">
        <a href="../achievement/">
            <div class="menu-box menu-achievement">
                <i class="fas fa-achievement">6</i>
                <div class="menu-label">Achievement</div>
            </div>
        </a>

        <a href="../major/">
            <div class="menu-box menu-major">
                <i class="fas fa-major">7</i>
                <div class="menu-label">Major</div>
            </div>
        </a>

        <a href="../teacher/">
            <div class="menu-box menu-teacher">
                <i class="fas fa-teacher">12</i>
                <div class="menu-label">Teacher</div>
            </div>
        </a>
    </div>

</body>

</html>


<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>