<?php
// Include your configuration file and session handling if necessary
include '../action/config.php';
session_start();

// Redirect to login if user is not logged in or if user is not an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle confirm and delete actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['confirm'])) {
        $transaction_id = intval($_POST['transaction_id']);

        // Mengonfirmasi transaksi
        $sql = "UPDATE transactions SET status='confirmed' WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->close();

        // Menghitung kembalian
        $sql = "SELECT total_price, payment_amount FROM transactions WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->bind_result($total_price, $payment_amount);
        $stmt->fetch();
        $stmt->close();

        $change = $payment_amount - $total_price;

        // Update kembalian dalam transaksi
        $sql = "UPDATE transactions SET `change`=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $change, $transaction_id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $transaction_id = intval($_POST['transaction_id']);
        $sql = "DELETE FROM transactions WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch all transactions from the database with user names
$sql = "
    SELECT t.id, t.user_id,t.payment_proof, t.total_price, t.status, t.created_at, u.username AS user_name
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <?php include 'admin_navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Kelola Transaksi</h1>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Pengguna</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Bukti Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td>Rp <?= number_format(floatval($row['total_price']), 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <?php if (!empty($row['payment_proof'])): ?>
                                        <a href="../uploads/payment_proofs/<?= htmlspecialchars($row['payment_proof']) ?>">
                                            <button class="btn btn-success btn-sm">Lihat payment</button>
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] != 'confirmed'): ?>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="transaction_id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="confirm" class="btn btn-success btn-sm">Konfirmasi</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="transaction_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="delete" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                    <a href="view_receipt.php?transaction_id=<?= $row['id'] ?>" target="_blank"
                                        class="btn btn-primary btn-sm">Lihat Struk</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center">Tidak ada transaksi yang ditemukan.</p>
        <?php endif; ?>

    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<?php
$conn->close();
?>