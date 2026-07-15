<?php
include '../action/config.php';
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Function to handle image upload
function uploadImage($file)
{
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $uploadOk = 1;

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return null;
    }

    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return null;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return null;
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return basename($file["name"]);
    } else {
        return null;
    }
}

// Handle add category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = $_POST['category_name'];
    $sql = "INSERT INTO categories (name) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        $message = "New category added successfully";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Handle add menu item
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_menu'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $stock = $_POST['stock'];
    $image = uploadImage($_FILES['image']);

    if ($image === null) {
        $error = "Error uploading image.";
    } else {
        $sql = "INSERT INTO menu (name, description, price, category_id, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdiss", $name, $description, $price, $category_id, $stock, $image);

        if ($stmt->execute()) {
            $message = "New menu item added successfully";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle delete menu item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM menu WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Menu item deleted successfully";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Handle edit menu item
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_menu'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $stock = $_POST['stock'];
    $image = $_FILES['image'];

    if ($image['size'] > 0) {
        // If new image is uploaded
        $image_name = uploadImage($image);
        if ($image_name === null) {
            $error = "Error uploading image.";
        } else {
            $sql = "UPDATE menu SET name=?, description=?, price=?, category_id=?, stock=?, image=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdisi", $name, $description, $price, $category_id, $stock, $image_name, $id);
        }
    } else {
        // If no new image uploaded
        $sql = "UPDATE menu SET name=?, description=?, price=?, category_id=?, stock=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdisi", $name, $description, $price, $category_id, $stock, $id);
    }

    if ($stmt->execute()) {
        $message = "Menu item updated successfully";
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Get all menu items and categories
$sql = "SELECT menu.id, menu.name, menu.description, menu.price, menu.stock, menu.image, categories.name as category_name 
        FROM menu 
        LEFT JOIN categories ON menu.category_id = categories.id";
$result = $conn->query($sql);

$sql_categories = "SELECT id, name FROM categories";
$categories_result = $conn->query($sql_categories);
$categories = [];
if ($categories_result->num_rows > 0) {
    while ($row = $categories_result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <?php include 'admin_navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Manage Menu</h1>

        <?php if (isset($message)): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="category_name">Category Name</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" required>
                </div>
                <div class="form-group col-md-2 align-self-end">
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </div>
        </form>

        <!-- Add Menu Item Form -->
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group col-md-2">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group col-md-3">
                    <label for="description">Description</label>
                    <input type="text" class="form-control" id="description" name="description" required>
                </div>
                <div class="form-group col-md-2">
                    <label for="price">Price</label>
                    <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                </div>
                <div class="form-group col-md-2">
                    <label for="category_id">Category</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="stock">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" required>
                </div>
                <div class="form-group col-md-2">
                    <label for="image">Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                </div>
                <div class="form-group col-md-2 align-self-end">
                    <button type="submit" name="add_menu" class="btn btn-primary">Add</button>
                </div>
            </div>
        </form>

        <!-- Menu Items Table -->
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>Rp <?= number_format(htmlspecialchars($row['price']), 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td><?= htmlspecialchars($row['stock']) ?></td>
                            <td>
                                <?php if (!empty($row['image'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($row['image']) ?>"
                                        alt="<?= htmlspecialchars($row['name']) ?>" style="width: 50px;">
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm edit-menu-btn" data-id="<?= $row['id'] ?>"
                                    data-name="<?= htmlspecialchars($row['name']) ?>"
                                    data-description="<?= htmlspecialchars($row['description']) ?>"
                                    data-price="<?= htmlspecialchars($row['price']) ?>"
                                    data-category_id="<?= $row['category_name'] ?>"
                                    data-stock="<?= htmlspecialchars($row['stock']) ?>"
                                    data-image="<?= htmlspecialchars($row['image']) ?>">Edit</button>
                                <a href="admin_manage_menu.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this menu item?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No menu items found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Menu Modal -->
    <div class="modal fade" id="editMenuModal" tabindex="-1" role="dialog" aria-labelledby="editMenuModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMenuModalLabel">Edit Menu Item</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" id="edit-menu-id" name="id">
                        <div class="form-group">
                            <label for="edit-name">Name</label>
                            <input type="text" class="form-control" id="edit-name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-description">Description</label>
                            <input type="text" class="form-control" id="edit-description" name="description" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-price">Price</label>
                            <input type="number" class="form-control" id="edit-price" name="price" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-category_id">Category</label>
                            <select class="form-control" id="edit-category_id" name="category_id" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit-stock">Stock</label>
                            <input type="number" class="form-control" id="edit-stock" name="stock" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-image">Image</label>
                            <input type="file" class="form-control" id="edit-image" name="image" accept="image/*">
                        </div>
                        <div class="form-group">
                            <img id="current-image" src="" alt="Current Image" style="width: 100px;">
                        </div>
                        <button type="submit" name="edit_menu" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.edit-menu-btn').click(function () {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var description = $(this).data('description');
                var price = $(this).data('price');
                var category_id = $(this).data('category_id');
                var stock = $(this).data('stock');
                var image = $(this).data('image');

                $('#edit-menu-id').val(id);
                $('#edit-name').val(name);
                $('#edit-description').val(description);
                $('#edit-price').val(price);
                $('#edit-category_id').val(category_id);
                $('#edit-stock').val(stock);

                // Display the current image
                if (image) {
                    $('#current-image').attr('src', '../uploads/' + image);
                } else {
                    $('#current-image').attr('src', ''); // Clear the image src attribute
                }

                $('#editMenuModal').modal('show');
            });

            $('#editMenuModal').on('hidden.bs.modal', function () {
                $('#current-image').attr('src', ''); // Clear the image src attribute on modal close
            });
        });
    </script>
</body>

</html>

<?php $conn->close(); ?>