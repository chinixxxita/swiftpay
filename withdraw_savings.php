<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

$user = $_SESSION['user_id'];
$withdraw = $_POST['withdraw_amount'] ?? 0;
$goal = $_POST['goal'] ?? 0;

if($withdraw <= 0 || empty($goal)){
    die("Invalid input. Amount: $withdraw, Goal ID: $goal");
}

// Check current savings
$result = $conn->query("SELECT Amount FROM Savings WHERE savingID='$goal' AND AccountID='$user'");
if(!$result) die("Query failed: ".$conn->error);

$data = $result->fetch_assoc();
if($withdraw > $data['Amount']){
    die("Withdraw amount exceeds saved amount");
}

// Deduct from savings
$updateSavings = $conn->query("UPDATE Savings SET Amount = Amount - $withdraw WHERE savingID='$goal' AND AccountID='$user'");
if(!$updateSavings) die("Failed to update savings: ".$conn->error);

// Add back to balance
$updateBalance = $conn->query("UPDATE Accounts SET Balance = Balance + $withdraw WHERE AccountID='$user'");
if(!$updateBalance) die("Failed to update balance: ".$conn->error);

header("Location: ../pages/savings.php");
exit();
?>