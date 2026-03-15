<?php
session_start();
include "../db.php";

if(isset($_POST['fullname'], $_POST['username'], $_POST['email'], $_POST['password'])){
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT AccountID FROM Accounts WHERE Username=? OR Email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        // Username or Email exists
        header("Location: ../pages/register.php?error=exists");
        exit;
    }

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO Accounts (FullName, Username, Email, Password, Balance) VALUES (?, ?, ?, ?, 0)");
    $stmt->bind_param("ssss", $fullname, $username, $email, $password);

    if($stmt->execute()){
        $new_user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $new_user_id;

        // Redirect to MPIN creation page
        header("Location: ../pages/create_mpin.php");
        exit;
    } else {
        header("Location: ../pages/register.php?error=failed");
        exit;
    }
} else {
    header("Location: ../pages/register.php");
    exit;
}
?>