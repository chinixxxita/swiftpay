<?php

session_start();
include "../db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM Accounts WHERE Email='$email'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

$user = mysqli_fetch_assoc($result);

if($password == $user['Password']){

$_SESSION['user_id'] = $user['AccountID'];

header("Location: ../pages/dashboard.php");

}else{
echo "Incorrect Password";
}

}else{
echo "User not found";
}

?>