<?php
session_start();
include "../db.php";

$txn_id = (int)($_GET['txn_id'] ?? 0);
$type = $_GET['type'] ?? 'unknown';

$row = null;

// Fetch transaction based on type
if ($type === 'load') {
    $stmt = $conn->prepare("SELECT * FROM Transactionlogs WHERE ID=? AND Type='Load'");
    $stmt->bind_param("i", $txn_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
} elseif ($type === 'transfer') {
    $stmt = $conn->prepare("SELECT * FROM Transactionlogs WHERE ID=? AND Type='Transfer'");
    $stmt->bind_param("i", $txn_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
} elseif ($type === 'bill') {
    // BillPayments table
    $stmt = $conn->prepare("SELECT * FROM BillPayments WHERE paymentID=?");
    $stmt->bind_param("i", $txn_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}
?>

<div class="container">
<?php if ($row) { ?>

<div class="receipt-card">

    <div class="receipt-header text-center">
        <h2 class="logo">SwiftPay</h2>
        <p class="sub-title">
            <?php 
            if ($type === 'load') echo "Load Purchase Receipt";
            elseif ($type === 'transfer') echo "Money Transfer Receipt";
            elseif ($type === 'bill') echo "Bill Payment Receipt";
            else echo "Transaction Receipt";
            ?>
        </p>
    </div>

    <div class="receipt-body">
        <div class="row">
            <div><strong>Transaction ID:</strong> #<?php echo $row['ID'] ?? $row['paymentID']; ?></div>
            <div><strong>Date:</strong> 
                <?php 
                $date = $row['DateTime'] ?? $row['Timestamp'] ?? $row['Date'] ?? '';
                echo date('M d, Y h:i A', strtotime($date)); 
                ?>
            </div>
            <div><strong>Type:</strong> <?php echo ucfirst($type); ?></div>
        </div>

        <hr>

        <div class="amount text-center">
            <h1>₱<?php echo number_format($row['Amount'] ?? 0,2); ?></h1>
        </div>

        <div class="details">
        <?php if($type==='load'){ ?>
            <p><strong>Network:</strong> <?php echo $row['Receiver']; ?></p>
            <p><strong>Mobile:</strong> <?php echo $_POST['mobile'] ?? '-'; ?></p>
        <?php } elseif($type==='transfer'){ ?>
            <p><strong>From:</strong> <?php echo $row['Sender']; ?></p>
            <p><strong>To:</strong> <?php echo $row['Receiver']; ?></p>
        <?php } elseif($type==='bill'){ ?>
            <p><strong>Payer Account:</strong> <?php echo $row['AccountID']; ?></p>
            <p><strong>Category:</strong> <?php echo $row['Category']; ?></p>
            <p><strong>Provider:</strong> <?php echo $row['Provider']; ?></p>
            <p><strong>Customer Number:</strong> <?php echo $row['CustomerNumber']; ?></p>
        <?php } ?>

        <?php if(!empty($row['Notes'])){ ?>
            <p><strong>Notes:</strong> <?php echo $row['Notes']; ?></p>
        <?php } ?>
        </div>

        <hr>

        <div class="text-center thank-you">
            <small>Thank you for using SwiftPay!</small>
        </div>

        <div class="text-center buttons">
            <button onclick="window.print()" class="btn btn-outline-primary">Print</button>
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

    </div>
</div>

<?php } else { ?>
    <div class="alert-card">
        Receipt not found for this transaction.
    </div>
<?php } ?>
</div>

<style>
/* Container */
.container { max-width:600px; margin:50px auto; font-family:Arial, sans-serif; }

/* Receipt Card */
.receipt-card { background:white; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1); padding:30px; }

/* Header */
.receipt-header .logo { color:#2563eb; margin-bottom:5px; }
.sub-title { font-size:16px; color:#555; }

/* Body */
.receipt-body .row div { margin:5px 0; }
.amount h1 { color:#16a34a; margin:15px 0; }

/* Details */
.details p { margin:5px 0; }

/* Buttons */
.buttons { margin-top:20px; }
.buttons .btn { margin:5px; padding:10px 20px; border-radius:8px; text-decoration:none; cursor:pointer; }
.btn-outline-primary { border:1px solid #2563eb; color:#2563eb; background:white; }
.btn-outline-primary:hover { background:#2563eb; color:white; }
.btn-primary { background:#2563eb; color:white; border:none; }
.btn-primary:hover { background:#1e40af; }

/* Alert Card */
.alert-card { max-width:400px; margin:100px auto; padding:20px; border-radius:12px; background:#f8d7da; color:#842029; text-align:center; font-weight:bold; box-shadow:0 5px 15px rgba(0,0,0,0.1); }

/* Print */
@media print { .buttons { display:none; } }
</style>