<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get the IDs to delete
$delete_ids = $_POST['delete_ids'] ?? [];

if(empty($delete_ids)){
    header("Location: ../pages/history.php");
    exit;
}

// Sanitize IDs
$delete_ids = array_map('intval', $delete_ids);
$ids_str = implode(',', $delete_ids);

// Optional: only delete transactions that belong to this user
// For Load & Transfer transactions
$conn->query("DELETE FROM Transactionlogs WHERE ID IN ($ids_str) AND (Sender = (SELECT Username FROM Accounts WHERE AccountID = $user_id) OR Receiver = (SELECT Username FROM Accounts WHERE AccountID = $user_id))");

// For Bill Payments
$conn->query("DELETE FROM BillPayments WHERE paymentID IN ($ids_str) AND AccountID = $user_id");

header("Location: ../pages/history.php?deleted=1");
exit;
?>

<?php include 'footer.php'; ?>