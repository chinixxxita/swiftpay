<?php
session_start();
include "../db.php";

$user_id = $_SESSION['user_id'];
$user_result = $conn->query("SELECT Username, Balance FROM Accounts WHERE AccountID=$user_id");
$user = $user_result->fetch_assoc();
$msg = $_GET['msg'] ?? '';
$type = $_GET['type'] ?? 'warning';
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">
<h2>Transfer Money</h2>

<!-- Alert card -->
<div id="alertCard" class="alert-card" style="display:none;">
  <span id="alertMessage"></span>
  <span class="close-alert" onclick="document.getElementById('alertCard').style.display='none'">&times;</span>
</div>

<div class="card">
<form action="../actions/transfer_money.php" method="POST" onsubmit="return confirmTransfer()">
  <input type="text" name="receiver" id="receiver" placeholder="Receiver Username" required>
  
  <input type="text" id="amount" name="amount" placeholder="Amount" readonly required>
  <p style="font-size:14px; color:#555;">Available Balance: ₱<?php echo number_format($user['Balance'],2); ?></p>

  <div class="num-keypad">
    <?php
    $keys = ['1','2','3','4','5','6','7','8','9','0','.','⌫'];
    foreach($keys as $key){
      echo "<button type='button' class='key'>$key</button>";
    }
    ?>
  </div>
  
  <button class="btn">Send</button>

</form>
</div>
</div>

<script>
const amountInput = document.getElementById('amount');
document.querySelectorAll('.num-keypad .key').forEach(button=>{
  button.addEventListener('click', ()=>{
    const val = button.innerText;
    if(val === '⌫'){
      amountInput.value = amountInput.value.slice(0,-1);
    } else {
      amountInput.value += val;
    }
  });
});

function confirmTransfer(){
  const receiver = document.getElementById('receiver').value.trim();
  const amount = parseFloat(amountInput.value);

  if(!receiver){
    showAlert("Enter receiver username", "error");
    return false;
  }

  if(isNaN(amount) || amount <= 0){
    showAlert("Enter a valid amount", "error");
    return false;
  }

  return true;
}

// Alert card function
function showAlert(message, type='warning'){
  const card = document.getElementById('alertCard');
  const msg = document.getElementById('alertMessage');
  
  if(type === 'success'){
    card.style.background = '#d1fae5';
    card.style.color = '#065f46';
  } else if(type === 'error'){
    card.style.background = '#fee2e2';
    card.style.color = '#b91c1c';
  } else {
    card.style.background = '#fef3c7';
    card.style.color = '#92400e';
  }

  msg.textContent = message;
  card.style.display = 'block';
  setTimeout(()=>{ card.style.display='none'; }, 4000);
}

// Show message from GET parameter
<?php if($msg): ?>
window.onload = function(){
  showAlert("<?php echo addslashes($msg); ?>","<?php echo $type; ?>");
}
<?php endif; ?>
</script>

<?php include 'footer.php'; ?>