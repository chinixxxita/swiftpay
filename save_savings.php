<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

$user = $_SESSION['user_id'];
$amount = $_POST['amount'] ?? 0;
$goal = $_POST['goal'] ?? 0;

if($amount <= 0 || empty($goal)){
    die("Invalid input. Amount: $amount, Goal ID: $goal");
}

// Check balance
$result = $conn->query("SELECT Balance FROM Accounts WHERE AccountID='$user'");
if(!$result) die("Balance query failed: ".$conn->error);

$data = $result->fetch_assoc();
if($data['Balance'] < $amount){
    die("Insufficient balance. Current: {$data['Balance']}, Tried: $amount");
}

// Deduct balance
$updateBalance = $conn->query("UPDATE Accounts SET Balance = Balance - $amount WHERE AccountID='$user'");
if(!$updateBalance) die("Failed to update balance: ".$conn->error);

// Add to savings
$updateSavings = $conn->query("UPDATE Savings SET Amount = Amount + $amount WHERE savingID='$goal' AND AccountID='$user'");
if(!$updateSavings) die("Failed to update savings: ".$conn->error);

header("Location: ../pages/savings.php");
exit();
?>