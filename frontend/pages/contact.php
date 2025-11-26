<?php
// ambil data kontak
$qContact = "SELECT * FROM contacts";
$resultContact = mysqli_query($connect, $qContact) or die(mysqli_error($connect));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .contact-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px 20px;
            text-align: center;
            transition: 0.3s;
            background: #fff;
        }

        .contact-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        .icon-1 {
            background: #f8d7da;
        }

        .icon-2 {
            background: #d1ecf1;
        }

        .icon-3 {
            background: #fff3cd;
        }

        .contact-title {
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <!-- Contact Section -->
    <section id="contact" class="">
        <div class="container">
            <div class="container section-title text">
                <h2>Kontak</h2>
            </div>
            <div class="row g-4 justify-content-center">

                <?php while ($item = mysqli_fetch_object($resultContact)) : ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="contact-card">
                            <div class="contact <?= htmlspecialchars($item->contact) ?>">
                                <img src="../storages/contact/<?= htmlspecialchars($item->img) ?>" width="32" alt="">
                            </div>
                            <p class="contact-title">
                                <a href="<?= htmlspecialchars($item->link_url) ?>" target="_blank">
                                    <?= htmlspecialchars($item->contact) ?>
                                </a>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>

            </div>
        </div>
    </section>
    <!-- End Contact Section -->

</body>

</html>