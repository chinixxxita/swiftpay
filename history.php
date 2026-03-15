<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get username
$user_query = $conn->query("SELECT Username FROM Accounts WHERE AccountID = $user_id");
if($user_row = $user_query->fetch_assoc()){
    $username = $user_row['Username'];
} else {
    die("User not found.");
}

// Fetch Load & Transfer transactions
$transactions = [];

// Load
$load_res = $conn->query("SELECT ID, Sender, Receiver, Amount, DateTime, 'load' AS Type FROM Transactionlogs WHERE Type='Load' AND Sender='$username'");
while($row = $load_res->fetch_assoc()) $transactions[] = $row;

// Transfer
$transfer_res = $conn->query("SELECT ID, Sender, Receiver, Amount, DateTime, 'transfer' AS Type FROM Transactionlogs WHERE Type='Transfer' AND (Sender='$username' OR Receiver='$username')");
while($row = $transfer_res->fetch_assoc()) $transactions[] = $row;

// Bill Payments
$bill_res = $conn->query("SELECT paymentID AS ID, AccountID AS Sender, CustomerNumber AS Receiver, Amount, Date AS DateTime, 'bill' AS Type, Category, Provider FROM BillPayments WHERE AccountID=$user_id");
while($row = $bill_res->fetch_assoc()) $transactions[] = $row;

// Sort all by DateTime DESC
usort($transactions, function($a,$b){
    return strtotime($b['DateTime']) - strtotime($a['DateTime']);
});
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">
<h2>Transaction History</h2>

<?php if(count($transactions) > 0) { ?>
<form action="../actions/delete_transaction.php" method="POST">
    <div class="card history-controls-card">
        <div class="history-controls-grid">
            <div class="select-all-container">
                <input type="checkbox" id="select-all">
                <label for="select-all"><strong>Select All</strong></label>
            </div>
            <div>
                <button type="submit" class="btn btn-danger btn-small">Delete Selected</button>
            </div>
        </div>
    </div>

    <div class="transactions-cards">
        <?php foreach($transactions as $row) { ?>
        <div class="transaction-card">
            <div class="txn-header">
                <div><strong>ID:</strong> #<?php echo $row['ID']; ?></div>
                <div><strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($row['DateTime'])); ?></div>
            </div>
            <div class="txn-body">
                <p><strong>Sender:</strong> <?php echo $row['Sender']; ?></p>
                <p><strong>Receiver:</strong> <?php echo $row['Receiver']; ?></p>
                <p><strong>Amount:</strong> ₱<?php echo number_format($row['Amount'],2); ?></p>
                <p><strong>Type:</strong> 
                <?php 
                    $type_lower = strtolower($row['Type']);
                    if($type_lower === 'load') echo "Load → " . $row['Receiver'];
                    elseif($type_lower === 'transfer') echo "Transfer";
                    elseif($type_lower === 'bill') echo "Bill Payment → {$row['Category']} ({$row['Provider']})";
                    else echo ucfirst($row['Type']);
                ?>
                </p>
            </div>
            <div class="txn-footer">
                <a href="receipt.php?txn_id=<?php echo $row['ID']; ?>&type=<?php echo $row['Type']; ?>" class="btn btn-primary btn-small">View Receipt</a>
                <div class="checkbox-container">
                    <input type="checkbox" name="delete_ids[]" value="<?php echo $row['ID']; ?>"> Select
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</form>
<?php } else { ?>
<!-- Empty Transaction Card -->
<div class="transactions-cards">
    <div class="transaction-card empty-card">
        <div class="txn-header">
            <div><strong>ID:</strong> #0000</div>
            <div><strong>Date:</strong> --/--/----</div>
        </div>
        <div class="txn-body">
            <p><strong>Sender:</strong> --</p>
            <p><strong>Receiver:</strong> --</p>
            <p><strong>Amount:</strong> ₱0.00</p>
            <p><strong>Type:</strong> --</p>
        </div>
        <div class="txn-footer">
            <a href="#" class="btn btn-primary btn-small disabled">View Receipt</a>
            <div class="checkbox-container">
                <input type="checkbox" disabled> Select
            </div>
        </div>
    </div>
</div>
<?php } ?>

<script>
document.getElementById('select-all').addEventListener('change', function() {
    let checkboxes = document.querySelectorAll('.transactions-cards input[type="checkbox"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>

<?php include 'footer.php'; ?>