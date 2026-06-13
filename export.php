<?php
session_start();
require_once './config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

// Fetch transactions
$sql = "
    SELECT 
        t.transaction_id,
        t.amount,
        t.description,
        t.category,
        tt.type_name as transaction_type,
        t.created_at
    FROM transaction t
    JOIN transactiontype tt ON t.t_type_id = tt.t_type_id
    WHERE t.user_id = ?
    ORDER BY t.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$filename = "transactions_export_" . date('Ymd') . ".csv";

// Set headers for download
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// Write header row
fputcsv($output, ['Transaction ID', 'Type', 'Amount', 'Description', 'Category', 'Date/Time']);

// Write data rows
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['transaction_id'],
        ucfirst($row['transaction_type']),
        number_format($row['amount'], 2, '.', ''),
        $row['description'],
        $row['category'],
        $row['created_at']
    ]);
}

fclose($output);
$stmt->close();
$conn->close();
exit();
?>
