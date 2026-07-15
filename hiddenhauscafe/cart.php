<?php
// Include your configuration file and session handling if necessary
include 'action/config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Initialize an empty cart array in session if not already initialized
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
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

// Handle actions (add, remove, clear, checkout) on cart
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_to_cart'])) {
        $item_id = intval($_POST['item_id']);

        // Increment item quantity in cart or set to 1 if not present
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]++;
        } else {
            $_SESSION['cart'][$item_id] = 1;
        }
    } elseif (isset($_POST['remove_from_cart'])) {
        $item_id = intval($_POST['item_id']);

        // Remove item from cart
        if (isset($_SESSION['cart'][$item_id])) {
            unset($_SESSION['cart'][$item_id]);
            $_SESSION['notification'] = "Item removed from cart.";
        }
    } elseif (isset($_POST['clear_cart'])) {
        // Clear the entire cart
        $_SESSION['cart'] = [];
    } elseif (isset($_POST['checkout'])) {
        $user_id = $_SESSION['user_id'];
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
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, total_price, status) VALUES (?, ?, 'pending')");
            $stmt->bind_param("id", $user_id, $total_price);
            $stmt->execute();
            $transaction_id = $stmt->insert_id;
            $stmt->close();

            foreach ($cart_items as $cart_item) {
                $stmt = $conn->prepare("INSERT INTO transaction_details (transaction_id, item_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iiidd", $transaction_id, $cart_item['item_id'], $cart_item['quantity'], $cart_item['price'], $cart_item['total']);
                $stmt->execute();
                $stmt->close();

                $stmt = $conn->prepare("UPDATE menu SET stock = stock - ? WHERE id = ?");
                $stmt->bind_param("ii", $cart_item['quantity'], $cart_item['item_id']);
                $stmt->execute();
                $stmt->close();
            }

            unset($_SESSION['cart']);
            header("Location: success.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            color: #343a40;
        }

        .cart-item {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .cart-item h4 {
            margin-bottom: 10px;
            font-size: 1.25rem;
            color: #000000;
        }

        .cart-item p {
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .cart-item .btn {
            border-radius: 5px;
        }

        .cart-summary {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .cart-summary h5 {
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: #000000;
        }

        .cart-summary p {
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .btn-custom {
            border-radius: 5px;
            padding: 10px 20px;
        }

        .btn-success-custom {
            background-color: #28a745;
            border: none;
        }

        .btn-danger-custom {
            background-color: #dc3545;
            border: none;
        }

        .btn-success-custom:hover,
        .btn-danger-custom:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center mb-5">Pesanan</h1>

        <?php if (isset($_SESSION['notification'])): ?>
            <div class="alert alert-success text-center">
                <?= htmlspecialchars($_SESSION['notification']) ?>
                <?php unset($_SESSION['notification']); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="alert alert-info text-center">
                        Pesanan kamu belum di isi. <a href="menu.php" class="alert-link">Go to Menu</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($_SESSION['cart'] as $item_id => $quantity): ?>
                        <?php
                        $sql_item = "SELECT * FROM menu WHERE id=?";
                        $stmt_item = $conn->prepare($sql_item);
                        $stmt_item->bind_param("i", $item_id);
                        $stmt_item->execute();
                        $result_item = $stmt_item->get_result();

                        if ($result_item->num_rows > 0) {
                            $item = $result_item->fetch_assoc();
                        }
                        ?>
                        <div class="cart-item">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <p><?= htmlspecialchars($item['description']) ?></p>
                            <p><strong>Price: <?= formatRupiah($item['price']) ?></strong></p>
                            <p><strong>Quantity: <?= $quantity ?></strong></p>
                            <form method="post" action="">
                                <input type="hidden" name="item_id" value="<?= $item_id ?>">
                                <button type="submit" name="remove_from_cart" class="btn btn-danger btn-sm btn-custom">Remove from Cart</button>
                            </form>
                        </div>
                        <?php $stmt_item->close(); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <div class="cart-summary">
                    <h5>Cart Pesanan</h5>
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <p>Total Items: <?= count($_SESSION['cart']) ?></p>
                        <p>Total Price: <?= formatRupiah(calculateTotalPrice($_SESSION['cart'], $conn)) ?></p>
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger"><?= $error_message ?></div>
                        <?php endif; ?>
                        <form method="post" action="order_confirmation.php">
                            <button type="submit" class="btn btn-success btn-custom btn-success-custom">Proceed to Checkout</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<?php
$conn->close();
?>
