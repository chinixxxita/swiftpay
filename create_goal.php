<?php
session_start();
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">

<h2>Create Savings Goal</h2>

<div class="card">

<form action="../actions/create_goal.php" method="POST">

<input type="text" name="category" placeholder="Goal Name" required>

<input type="number" name="goal" placeholder="Goal Amount" required>

<button class="btn">Create Goal</button>

</form>

</div>

</div>

<?php include 'footer.php'; ?>