<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user balance
$user = $conn->query("SELECT Balance FROM Accounts WHERE AccountID=$user_id")->fetch_assoc();
$balance = $user['Balance'];

// Fetch savings goals
$goals = $conn->query("SELECT * FROM Savings WHERE AccountID=$user_id");
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">

<h2>My Savings</h2>

<!-- Save Money Card -->
<div class="card">
    <h3>Save Money</h3>
    <p>Available Balance: <strong>₱<?php echo number_format($balance,2); ?></strong></p>
    <form action="../actions/save_savings.php" method="POST">
        <input type="number" name="amount" placeholder="Enter amount to save" min="1" step="0.01" required>
        <select name="goal" required>
            <option value="">Select Savings Goal</option>
            <?php while($g = $goals->fetch_assoc()): ?>
                <option value="<?php echo $g['savingID']; ?>"><?php echo $g['Category']; ?></option>
            <?php endwhile; ?>
        </select>
        <button class="btn">Save</button>
    </form>
</div>

<!-- Create Goal Button -->
<div class="card create-goal-card">
    <h3>Create New Savings Goal</h3>
    <a href="create_goal.php" class="btn">Create Goal</a>
</div>

<!-- Savings Goals List -->
<h3>Your Goals</h3>
<?php
$goals = $conn->query("SELECT * FROM Savings WHERE AccountID=$user_id");

if($goals->num_rows > 0):
    while($row = $goals->fetch_assoc()):
        $goalAmount = (float)$row['GoalAmount'];
        $savedAmount = (float)$row['Amount'];
        $progress = ($goalAmount > 0) ? ($savedAmount / $goalAmount) * 100 : 0;
        $progress = min($progress, 100);
        $completed = ($progress >= 100) ? true : false;
?>
<div class="card">
    <h4><?php echo $row['Category']; ?> <?php if($completed) echo "🎉"; ?></h4>
    <div class="progress" data-progress="<?php echo $progress; ?>" data-complete="<?php echo $completed ? '1' : '0'; ?>">
        <div class="progress-bar">0%</div>
    </div>
    <p>₱<?php echo number_format($savedAmount,2); ?> / ₱<?php echo number_format($goalAmount,2); ?></p>

    <!-- Withdraw Form -->
    <?php if($savedAmount > 0): ?>
    <form action="../actions/withdraw_savings.php" method="POST" style="margin-top:10px;">
        <input type="number" name="withdraw_amount" placeholder="Amount to withdraw" min="1" max="<?php echo $savedAmount; ?>" step="0.01" required>
        <input type="hidden" name="goal" value="<?php echo $row['savingID']; ?>">
        <button class="btn" style="background:#f87171;">Withdraw</button>
    </form>
    <?php endif; ?>
</div>
<?php
    endwhile;
else:
    echo "<div class='alert-card'>No savings goals yet. Create one!</div>";
endif;
?>

</div>

<style>
.create-goal-card { text-align:center; margin-top:15px; }
.progress { width:100%; background:#eee; border-radius:10px; overflow:hidden; margin-top:10px; }
.progress-bar { color:white; text-align:center; height:18px; font-size:12px; width:0%; transition: width 1.5s ease-in-out; background:#2563eb; }
.progress-bar.completed { background:#22c55e; }
.alert-card { padding:15px; background:#f8d7da; color:#842029; border-radius:10px; text-align:center; }
.card form button { padding:5px 12px; border:none; border-radius:5px; color:white; cursor:pointer; font-size:12px; }
.card form button:hover { opacity:0.9; }
</style>

<script>
// Animate progress bars and show completion
window.addEventListener('DOMContentLoaded', () => {
    const progressBars = document.querySelectorAll('.progress');
    progressBars.forEach(bar => {
        const progressValue = bar.getAttribute('data-progress');
        const isComplete = bar.getAttribute('data-complete') === '1';
        const innerBar = bar.querySelector('.progress-bar');

        setTimeout(() => {
            innerBar.style.width = progressValue + '%';
            innerBar.textContent = Math.round(progressValue) + '%';
            if(isComplete){
                innerBar.classList.add('completed');
            }
        }, 100);
    });
});
</script>

<?php include 'footer.php'; ?>