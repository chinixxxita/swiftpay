<?php

$conn = new mysqli("localhost","root","","swiftpay");

if($conn->connect_error){
die("Connection failed");
}

?>