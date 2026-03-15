<?php
session_start();
include "../db.php";

$sender_id = $_SESSION['user_id'];
$receiver_username = trim($_POST['receiver']);
$amount = floatval($_POST['amount']);

// Fetch sender info
$stmt = $conn->prepare("SELECT Username, Balance FROM Accounts WHERE AccountID=?");
$stmt->bind_param("i", $sender_id);
$stmt->execute();
$sender = $stmt->get_result()->fetch_assoc();

if (!$sender) {
    die("<div class='alert-card'>Sender not found!</div>");
}

// Fetch receiver info
$stmt = $conn->prepare("SELECT AccountID, Username FROM Accounts WHERE Username=?");
$stmt->bind_param("s", $receiver_username);
$stmt->execute();
$receiver = $stmt->get_result()->fetch_assoc();

if (!$receiver) {
    die("<div class='alert-card'>Receiver does not exist!</div>");
}

// Check balance
if ($sender['Balance'] < $amount) {
    die("<div class='alert-card'>Insufficient balance! Your balance is ₱" . number_format($sender['Balance'],2) . "</div>");
}

// Deduct sender balance
$stmt = $conn->prepare("UPDATE Accounts SET Balance=Balance-? WHERE AccountID=?");
$stmt->bind_param("di", $amount, $sender_id);
$stmt->execute();

// Add receiver balance
$stmt = $conn->prepare("UPDATE Accounts SET Balance=Balance+? WHERE AccountID=?");
$stmt->bind_param("di", $amount, $receiver['AccountID']);
$stmt->execute();

// Record transaction
$stmt = $conn->prepare("INSERT INTO Transactionlogs(Sender, Receiver, Type, Amount) VALUES (?, ?, 'Transfer', ?)");
$stmt->bind_param("ssi", $sender['Username'], $receiver['Username'], $amount);
$stmt->execute();
$txn_id = $stmt->insert_id;

// Redirect to receipt page
echo "<script>
    window.location='../pages/receipt.php?txn_id=$txn_id&type=transfer';
</script>";
?>