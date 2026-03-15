<!DOCTYPE html>
<html>

<head>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
<div class="container">

<h1 class="logo">SwiftPay</h1>

<div class="card">

<h2>Create Account</h2>

<form action="../actions/register.php" method="POST">

    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button class="btn">Sign Up</button>
</form>

<a href="../index.php">Back to Login</a>

</div>

</div>
</body>
</html>