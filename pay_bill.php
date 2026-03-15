<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/billpay.php");
    exit();
}

$id = $_SESSION['user_id'];
$category = $_POST['category'] ?? '';
$provider = $_POST['provider'] ?? '';
$customer_number = $_POST['customer_id'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);

if(empty($category) || empty($provider) || empty($customer_number) || $amount <= 0){
    header("Location: ../pages/billpay.php?error=invalid");
    exit;
}

// Check balance
$stmt = $conn->prepare("SELECT Balance FROM Accounts WHERE AccountID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$sender_bal = $result->fetch_assoc()['Balance'];

if($amount > $sender_bal){
    header("Location: ../pages/billpay.php?error=insufficient");
    exit;
}

// Deduct balance
$stmt = $conn->prepare("UPDATE Accounts SET Balance = GREATEST(Balance - ?, 0) WHERE AccountID = ?");
$stmt->bind_param("di", $amount, $id);
$stmt->execute();

// Insert into BillPayments table
$stmt = $conn->prepare("INSERT INTO BillPayments (AccountID, Category, Provider, CustomerNumber, Amount) VALUES (?,?,?,?,?)");
$stmt->bind_param("isssd", $id, $category, $provider, $customer_number, $amount);
$stmt->execute();
$txn_id = $conn->insert_id;

// Redirect to receipt
echo "<script>alert('Bill paid!'); window.location='../pages/receipt.php?txn_id=".mysqli_insert_id($conn)."&type=bill';</script>";
?>