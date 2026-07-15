<?php
// Include your configuration file and session handling if necessary
include 'action/config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Retrieve user information from the database based on $_SESSION['user_id']
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found"; // Handle error if user not found (should not occur if session is managed correctly)
    exit;
}

$stmt->close();

// Initialize variables for storing error/success messages
$old_password_err = $new_password_err = $confirm_password_err = "";
$success_message = "";

// Process form submission when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate old password
    if (empty(trim($_POST["old_password"]))) {
        $old_password_err = "Please enter your current password.";
    } else {
        $old_password = trim($_POST["old_password"]);

        // Check if entered password matches the current password
        if (password_verify($old_password, $user['password'])) {
            // Password is correct, proceed to change password
            $new_password = trim($_POST["new_password"]);
            $confirm_password = trim($_POST["confirm_password"]);

            // Validate new password
            if (empty($new_password)) {
                $new_password_err = "Please enter a new password.";
            } elseif (strlen($new_password) < 6) {
                $new_password_err = "Password must have at least 6 characters.";
            }

            // Validate confirm password
            if (empty($confirm_password)) {
                $confirm_password_err = "Please confirm password.";
            } elseif ($new_password != $confirm_password) {
                $confirm_password_err = "Password did not match.";
            }

            // Update password in the database if there are no errors
            if (empty($new_password_err) && empty($confirm_password_err)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE users SET password = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("si", $hashed_password, $user_id);
                if ($update_stmt->execute()) {
                    $success_message = "Password updated successfully.";
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }
                $update_stmt->close();
            }

        } else {
            $old_password_err = "Incorrect password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .change-password-form {
            margin-top: 50px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="change-password-form">
        <h2 class="text-center">Change Password</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label for="old_password">Current Password</label>
                        <input type="password" name="old_password" id="old_password" class="form-control <?php echo (!empty($old_password_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $old_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $new_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>">
                        <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </div>
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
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

<?php
$conn->close();
?>
