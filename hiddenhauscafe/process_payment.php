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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $payment_method = $_POST['payment_method'];
    $total_price = calculateTotalPrice($_SESSION['cart'], $conn);
    $cart_items = [];

    foreach ($_SESSION['cart'] as $item_id => $quantity) {
        $stmt = $conn->prepare("SELECT name, price, stock FROM menu WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $item = $result->fetch_assoc();
        $stmt->close();

        if ($quantity > $item['stock']) {
            $error_message = "Stok hanya tersedia " . $item['stock'] . " items untuk " . $item['name'] . ".";
            break;
        }

        $cart_items[] = [
            'item_id' => $item_id,
            'quantity' => $quantity,
            'price' => $item['price'],
            'total' => $item['price'] * $quantity,
            'name' => $item['name']
        ];
    }

    if (!isset($error_message)) {
        // Start transaction
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, total_price, status, payment_method) VALUES (?, ?, 'pending', ?)");
            $stmt->bind_param("ids", $user_id, $total_price, $payment_method);
            $stmt->execute();
            $transaction_id = $stmt->insert_id;
            $stmt->close();

            foreach ($cart_items as $cart_item) {
                $stmt = $conn->prepare("INSERT INTO transaction_details (transaction_id, item_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iiidd", $transaction_id, $cart_item['item_id'], $cart_item['quantity'], $cart_item['price'], $cart_item['total']);
                $stmt->execute();
                $stmt->close();

                // Update stock
                $stmt = $conn->prepare("UPDATE menu SET stock = stock - ? WHERE id = ?");
                $stmt->bind_param("ii", $cart_item['quantity'], $cart_item['item_id']);
                $stmt->execute();
                $stmt->close();
            }

            // Commit transaction
            $conn->commit();

            unset($_SESSION['cart']);

            if ($payment_method == 'qris') {
                // Redirect to a page showing QRIS payment instructions
                header("Location: qris_instructions.php?transaction_id=" . $transaction_id);
            } else {
                // Redirect to a success page
                header("Location: success.php");
            }
            exit();
        } catch (Exception $e) {
            // Rollback transaction if any error occurs
            $conn->rollback();
            $error_message = "Failed to process transaction. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-5">Processing Payment</h1>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
