<?php
session_start();
include "../db.php";

$user_id = $_SESSION['user_id'];
$amount = $_POST['amount'];
$network = $_POST['network'];
$mobile = $_POST['mobile'];

// Fetch user balance
$query = mysqli_query($conn,"SELECT Username,Balance FROM Accounts WHERE AccountID='$user_id'");
$data = mysqli_fetch_assoc($query);

$balance = $data['Balance'];
$username = $data['Username'];

if($balance < $amount){
    echo "<script>alert('Insufficient Balance'); window.history.back();</script>";
    exit();
}

// Deduct balance
$newBalance = $balance - $amount;
mysqli_query($conn,"UPDATE Accounts SET Balance='$newBalance' WHERE AccountID='$user_id'");

// Insert transaction
mysqli_query($conn,"INSERT INTO Transactionlogs(Sender,Receiver,Type,Amount)
VALUES('$username','$mobile','Load','$amount')");



echo "<script>alert('Load Purchased!'); window.location='../pages/receipt.php?txn_id=".mysqli_insert_id($conn)."&type=load';</script>";
?>