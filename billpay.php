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
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">


    <h2>Pay Bills</h2>
    <input id="bill-search" onkeyup="searchCategory()" placeholder="Search categories">

    <!-- Categories -->
    <div id="categories-list">
        <div class="category" data-type="wifi">Wi-Fi</div>
        <div class="category" data-type="water">Water</div>
        <div class="category" data-type="electricity">Electricity</div>
        <div class="category" data-type="cable">Cable TV</div>
    </div>

    <!-- Providers -->
    <div id="sub-options-list" style="display:none; margin-top:15px;">
        <h3 id="sub-title"></h3>
        <div id="sub-options"></div>
        <button onclick="backToCategories()" class="btn">Back</button>
    </div>

    <!-- Payment Form -->
    <div id="payment-form" style="display:none; margin-top:20px;">
        <h3 id="payment-title"></h3>
        <form method="POST" action="../actions/pay_bill.php">
            <input type="hidden" name="category" id="input-category">
            <input type="hidden" name="provider" id="input-provider">

            <label>Customer / Account ID</label>
            <input type="text" name="customer_id" placeholder="Enter account number" required>

            <label>Amount (Balance: ₱<?php echo number_format($balance,2); ?>)</label>
            <input type="number" name="amount" placeholder="Enter amount" min="1" step="0.01" max="<?php echo $balance; ?>" required>

            <button type="submit" class="btn" style="margin-top:10px;">Pay</button>
        </form>
        <button onclick="backToSubOptions()" class="btn" style="margin-top:10px; background:#f87171;">Back</button>
    </div>
</div>

<script>
const billOptions = {
    wifi: ["PLDT", "Globe Postpaid", "Smart Postpaid", "Converge"],
    water: ["Maynilad", "Water District"],
    electricity: ["Meralco"],
    cable: ["Cignal", "Sky Cable", "PLDT TV"]
};

// Search categories
function searchCategory() {
    let val = document.getElementById('bill-search').value.toLowerCase();
    document.querySelectorAll('#categories-list .category').forEach(c=>{
        c.style.display = c.innerText.toLowerCase().includes(val) ? 'block' : 'none';
    });
}

// Click category
document.querySelectorAll('.category').forEach(c=>{
    c.addEventListener('click', ()=>{
        const type = c.getAttribute('data-type');
        const subList = document.getElementById('sub-options');
        subList.innerHTML = '';
        document.getElementById('sub-title').innerText = c.innerText;

        billOptions[type].forEach(option=>{
            const div = document.createElement('div');
            div.className = 'bill-option';
            div.innerText = option;
            div.addEventListener('click', ()=>{
                document.getElementById('payment-title').innerText = `${c.innerText} → ${option}`;
                document.getElementById('input-category').value = c.innerText;
                document.getElementById('input-provider').value = option;

                document.getElementById('sub-options-list').style.display = 'none';
                document.getElementById('payment-form').style.display = 'block';
            });
            subList.appendChild(div);
        });

        document.getElementById('categories-list').style.display = 'none';
        document.getElementById('sub-options-list').style.display = 'block';
    });
});

function backToCategories() {
    document.getElementById('sub-options-list').style.display = 'none';
    document.getElementById('categories-list').style.display = 'block';
}

function backToSubOptions() {
    document.getElementById('payment-form').style.display = 'none';
    document.getElementById('sub-options-list').style.display = 'block';
}
</script>

<style>
.category, .bill-option {
    background:#2563eb;
    color:white;
    padding:12px;
    margin:5px 0;
    border-radius:8px;
    cursor:pointer;
    text-align:center;
    font-weight:bold;
    transition: background 0.3s;
}
.category:hover, .bill-option:hover { background:#1e40af; }
.btn {
    background:#2563eb;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
}
.btn:hover { background:#1e40af; }
</style>

<?php include 'footer.php'; ?>