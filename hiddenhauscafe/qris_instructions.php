<?php
// Include your configuration file and session handling if necessary
include 'action/config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$transaction_id = intval($_GET['transaction_id']);

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["payment_proof"])) {
    $transaction_id = intval($_POST['transaction_id']);
    $user_id = $_SESSION['user_id'];

    // Define the target directory for uploads
    $target_dir = "uploads/payment_proofs/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Generate a unique file name
    $image_file_type = strtolower(pathinfo($_FILES["payment_proof"]["name"], PATHINFO_EXTENSION));
    $unique_file_name = md5(time() . $_FILES["payment_proof"]["name"]) . '.' . $image_file_type;
    $target_file = $target_dir . $unique_file_name;
    $upload_ok = 1;

    // Check if image file is an actual image or fake image
    $check = getimagesize($_FILES["payment_proof"]["tmp_name"]);
    if ($check === false) {
        $upload_ok = 0;
        $error_message = "File is not an image.";
    }

    // Check file size (limit to 5MB)
    if ($_FILES["payment_proof"]["size"] > 5000000) {
        $upload_ok = 0;
        $error_message = "Sorry, your file is too large.";
    }

    // Allow certain file formats
    if ($image_file_type != "jpg" && $image_file_type != "png" && $image_file_type != "jpeg" && $image_file_type != "gif") {
        $upload_ok = 0;
        $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }

    // Check if $upload_ok is set to 0 by an error
    if ($upload_ok == 0) {
        $_SESSION['notification'] = $error_message;
        header("Location: qris_instructions.php?transaction_id=" . $transaction_id);
        exit;
    } else {
        // If everything is ok, try to upload file
        if (move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file)) {
            // Insert the file name into the database (not the full path)
            $stmt = $conn->prepare("UPDATE transactions SET payment_proof = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("sii", $unique_file_name, $transaction_id, $user_id);
            $stmt->execute();
            $stmt->close();

            // Kurangi stok barang berdasarkan transaksi
            $items_stmt = $conn->prepare("SELECT item_id, quantity FROM transaction_details WHERE transaction_id = ?");
            $items_stmt->bind_param("i", $transaction_id);
            $items_stmt->execute();
            $items_result = $items_stmt->get_result();

            while ($item = $items_result->fetch_assoc()) {
                $product_id = $item['item_id'];
                $quantity = $item['quantity'];

                // Kurangi stok barang
                $stock_stmt = $conn->prepare("UPDATE menu SET stock = stock - ? WHERE id = ?");
                $stock_stmt->bind_param("ii", $quantity, $product_id);
                $stock_stmt->execute();
                $stock_stmt->close();
            }

            $items_stmt->close();

            $_SESSION['notification'] = "The file " . basename($_FILES["payment_proof"]["name"]) . " has been uploaded.";
            header("Location: success.php");
            exit;
        } else {
            $_SESSION['notification'] = "Sorry, there was an error uploading your file.";
            header("Location: qris_instructions.php?transaction_id=" . $transaction_id);
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QRIS Payment Instructions</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .form-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .form-table td.label {
            text-align: right;
            width: 30%;
            font-weight: bold;
        }

        .form-table td.input {
            width: 70%;
        }

        .form-table input[type="file"] {
            width: 100%;
        }

        /* Tambahkan kelas untuk mengatur ukuran gambar */
        .qris-image {
            max-width: 200px;
            /* Atur sesuai kebutuhan */
            height: auto;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-5">QRIS Payment Instructions</h1>
        <div class="alert alert-info text-center">
            Please scan the QR code below to complete your payment.
        </div>
        <div class="text-center">
            <img src="uploads/qris.png" alt="QRIS QR Code" class="qris-image">
        </div>
        <div class="text-center mt-3">
            <!-- Tanda petik diperbaiki pada action -->
            <form action="qris_instructions.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="transaction_id" value="<?= $transaction_id ?>">
                <table class="form-table">
                    <tr>
                        <td class="label"><label for="payment_proof">Upload Payment Proof:</label></td>
                        <td class="input"><input type="file" name="payment_proof" id="payment_proof"
                                class="form-control-file" required></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center">
                            <button type="submit" class="btn btn-success btn-custom">Upload Payment Proof</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>