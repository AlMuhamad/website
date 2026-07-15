<?php
session_start();
include 'action/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Hidden Haus Coffee</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            /* Tambahkan ini untuk mencegah scroll horizontal */
        }

        .full-width-image {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            opacity: 0.5;
            position: fixed;
            /* Ubah dari absolute ke fixed */
            top: 0;
            left: 0;
            z-index: -1;
        }

        .container {
            position: relative;
            z-index: 1;
            color: #fff;
        }

        .text-center {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            text-align: center;
        }

        body {
            background-color: #000;
        }

        .location-title {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            color: #fff;
            z-index: 2;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 5px;
        }

        .map-container {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .map-container iframe {
            width: 100%;
            height: 300px;
            border: none;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <img src="uploads/caffe.png" alt="Hidden Haus Coffee & Tea" class="full-width-image">

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center">Hidden Haus Coffee & Tea</h1>
                <p class="text-center">
                    "Selamat datang di Hidden Haus Coffee & Tea, kedai kopi menawan yang terletak di Cimanggis komplek
                    perumahan Bukit Cengkeh. Dirancang dengan memadukan produktivitas dan relaksasi secara sempurna,
                    Hidden Haus menawarkan suasana yang unik dan menarik bagi mereka yang mencari tempat ideal untuk
                    bekerja atau sekadar bersantai."
                </p>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="location-title">Lokasi Caffe</h3>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15860.97698203592!2d106.8545641!3d-6.3624271!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed65056cafbf%3A0x4fcf37606d2e0551!2sHidden%20Haus%20Coffee%20%26%20Tea!5e0!3m2!1sid!2sid!4v1721667155884!5m2!1sid!2sid"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>