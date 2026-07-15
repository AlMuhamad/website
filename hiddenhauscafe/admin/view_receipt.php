<?php
// Include your configuration file and session handling if necessary
include '../action/config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get transaction ID from URL
$transaction_id = intval($_GET['transaction_id']);

// Fetch the transaction details from the database
$sql = "
    SELECT t.id, t.total_price, t.payment_proof, t.status, t.payment_method, t.created_at, u.username AS user_name
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    WHERE t.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $transaction_id);
$stmt->execute();
$result = $stmt->get_result();
$transaction = $result->fetch_assoc();

if (!$transaction) {
    echo "Transaction not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h1 class="text-center">Receipt</h1>

        <table class="table table-bordered table-striped">
            <tr>
                <th>ID Transaksi</th>
                <td><?= htmlspecialchars($transaction['id']) ?></td>
            </tr>
            <tr>
                <th>Nama Pengguna</th>
                <td><?= htmlspecialchars($transaction['user_name']) ?></td>
            </tr>
            <tr>
                <th>Total Harga</th>
                <td>Rp <?= number_format(floatval($transaction['total_price']), 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($transaction['status']) ?></td>
            </tr>
            <tr>
                <th>Metode Pembayaran</th>
                <td><?= htmlspecialchars($transaction['payment_method']) ?></td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td><?= htmlspecialchars($transaction['created_at']) ?></td>
            </tr>
        </table>

        <?php if ($transaction['payment_method'] == 'qris'): ?>
            <!-- Add any QRIS-specific information or elements here -->
        <?php else: ?>
            <!-- Add any other payment method specific information or elements here -->
        <?php endif; ?>
        <div class="text-right mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Cetak</button>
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