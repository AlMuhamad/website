<?php
include 'action/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    $isLoggedIn = false;
} else {
    $isLoggedIn = true;
}

$sql_categories = "SELECT id, name FROM categories";
$categories_result = $conn->query($sql_categories);
$categories = [];
if ($categories_result->num_rows > 0) {
    while ($row = $categories_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

function getMenuItemsByCategory($category_id, $conn)
{
    $sql = "SELECT menu.id, menu.name, menu.description, menu.price, menu.stock, menu.image, categories.name as category_name 
            FROM menu 
            LEFT JOIN categories ON menu.category_id = categories.id
            WHERE menu.category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $menu_items = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $menu_items[] = $row;
        }
    }
    $stmt->close();

    return $menu_items;
}

function formatRupiah($price)
{
    return "Rp " . number_format($price, 0, ',', '.');
}

$current_category_id = null;
if (isset($_GET['category_id'])) {
    $current_category_id = intval($_GET['category_id']);
}

$menu_items = [];
if ($current_category_id !== null) {
    $menu_items = getMenuItemsByCategory($current_category_id, $conn);
} else {
    $sql_all_menu = "SELECT menu.id, menu.name, menu.description, menu.price, menu.stock, menu.image, categories.name as category_name 
                    FROM menu 
                    LEFT JOIN categories ON menu.category_id = categories.id";
    $result_all_menu = $conn->query($sql_all_menu);

    if ($result_all_menu->num_rows > 0) {
        while ($row = $result_all_menu->fetch_assoc()) {
            $menu_items[] = $row;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    if (isset($_SESSION['user_id'])) {
        $item_id = intval($_POST['item_id']);
        $quantity = intval($_POST['quantity']);

        // Add to cart
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id] += $quantity;
        } else {
            $_SESSION['cart'][$item_id] = $quantity;
        }

        // Set success message
        $_SESSION['success_message'] = "Item berhasil ditambahkan ke keranjang.";
    } else {
        $error_message = "Please log in to add items to your cart.";
    }

    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .menu-item {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 100%;
        }

        .menu-item img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .menu-column {
            flex: 0 0 32%;
            display: flex;
            margin-bottom: 20px;
        }

        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Menu</h1>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <!-- Category Filters -->
        <div class="row mb-3">
            <div class="col-md-12">
                <ul class="list-inline text-center">
                    <li class="list-inline-item"><a href="menu.php">All</a></li>
                    <?php foreach ($categories as $category): ?>
                        <li class="list-inline-item">
                            <a href="menu.php?category_id=<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="menu-container">
            <?php if (empty($menu_items)): ?>
                <div class="col-md-12">
                    <p class="text-center">No menu items found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($menu_items as $item): ?>
                    <div class="menu-column">
                        <div class="menu-item">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <p><?= htmlspecialchars($item['description']) ?></p>
                            <p><strong>Price: <?= formatRupiah($item['price']) ?></strong></p>
                            <p><strong>Stock Available: <?= htmlspecialchars($item['stock']) ?></strong></p>
                            <?php if (!empty($item['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($item['image']) ?>"
                                     alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid">
                            <?php else: ?>
                                <p>No image available</p>
                            <?php endif; ?>
                            <?php if ($isLoggedIn): ?>
                                <form method="post" action="">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <div class="form-group">
                                        <label for="quantity<?= $item['id'] ?>">Quantity</label>
                                        <input type="number" name="quantity" id="quantity<?= $item['id'] ?>" class="form-control"
                                               min="1" max="<?= $item['stock'] ?>" value="1">
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm mt-2">Add to
                                        Cart
                                    </button>
                                </form>
                            <?php else: ?>
                                <p class="text-center mt-2">Login to add to cart</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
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

