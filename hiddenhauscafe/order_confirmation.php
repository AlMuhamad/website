<?php
// Include your configuration file and session handling if necessary
include 'action/config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Function to calculate total price of items in cart
function calculateTotalPrice($cart, $conn)
{
    $total = 0;

    foreach ($cart as $item_id => $quantity) {
        $sql = "SELECT price FROM menu WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $item_price = $row['price'];
            $total += $item_price * $quantity;
        }

        $stmt->close();
    }

    return $total;
}

// Function to format price in Rupiah
function formatRupiah($price)
{
    return "Rp " . number_format($price, 0, ',', '.');
}

$total_price = calculateTotalPrice($_SESSION['cart'], $conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            color: #343a40;
        }

        .payment-option {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .payment-option h4 {
            margin-bottom: 10px;
            font-size: 1.25rem;
            color: #000000;
        }

        .payment-option .btn {
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-5">Order Confirmation</h1>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="payment-option">
                    <h4>Total Price: <?= formatRupiah($total_price) ?></h4>
                    <form method="post" action="process_payment.php">
                        <div class="form-group">
                            <label for="payment_method">Choose Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="qris">QRIS</option>
                                <option value="kasir">Kasir</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success btn-custom">Proceed to Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
