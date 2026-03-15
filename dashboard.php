<?php
session_start();
include "../db.php";

$user_id = $_SESSION['user_id'] ?? 0;
$stmt = $conn->prepare("SELECT Username,Balance FROM Accounts WHERE AccountID=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Recent transactions
$txn_result = $conn->query("SELECT * FROM Transactionlogs WHERE Sender='".$user['Username']."' OR Receiver='".$user['Username']."' ORDER BY Current_Timestamp DESC LIMIT 5");
?>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="container">
<h1 class="logo">SwiftPay</h1>

<div class="wallet">
<h3><?php echo htmlspecialchars($user['Username']); ?></h3>
<p>Available Balance</p>
<h1>₱<?php echo number_format($user['Balance'],2); ?></h1>
</div>

<div class="menu">
<div class="card-btn" onclick="window.location='transfer.php'">
    <i class="fa-solid fa-paper-plane"></i> Transfer</div>
<div class="card-btn" onclick="window.location='buyload.php'"><i class="fa-solid fa-piggy-bank"></i> Load</div>
<div class="card-btn" onclick="window.location='billpay.php'"><i class="fa-solid fa-piggy-bank"></i> Bills</div>
<div class="card-btn" onclick="window.location='savings.php'"><i class="fa-solid fa-file-invoice-dollar"></i> Savings</div>
</div>

<div class="coming-soon">SwiftInvest (Coming Soon)</div>
<div class="coming-soon">Insurance (Coming Soon)</div>

<h3>Recent Transactions</h3>
<?php while($txn = $txn_result->fetch_assoc()): ?>
<div class="txn-card">
<?php echo htmlspecialchars($txn['Sender']); ?> → <?php echo htmlspecialchars($txn['Receiver']); ?><br>
₱<?php echo number_format($txn['Amount'],2); ?><br>
<small><?php echo date('M d, Y h:i A', strtotime($txn['DateTime'])); ?></small>
</div>
<?php endwhile; ?>

<div class="bottom-nav">
<a href="dashboard.php" class="active">Home</a>
<a href="transfer.php">Transfer</a>
<a href="buy_load.php">Load</a>
<a href="pay_bills.php">Bills</a>
<a href="profile.php">Profile</a>
</div>
</div>

<?php include 'footer.php'; ?>