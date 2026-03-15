<?php
session_start();
include "../db.php";


$user_id = $_SESSION['user_id'];
$user_result = $conn->query("SELECT Username,Balance FROM Accounts WHERE AccountID=$user_id");
$user = $user_result->fetch_assoc();
?>

<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-KKL4Pql+ehRfjWnGH5h+TYeyFq9Bk1wz0b1Ho/0YX5u70rQoO1Fak3E6XW5V0qYb/vknbRM1K2PzKc3ZCqtgug==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container">

  <h2>Buy Load</h2>

  <p style="font-weight:bold;">Available Balance: ₱<?php echo number_format($user['Balance'],2); ?></p>

  <!-- Alert Card -->
  <div id="alertCard" class="alert-card" style="display:none;">
    <span id="alertMessage"></span>
    <span class="close-alert" onclick="document.getElementById('alertCard').style.display='none'">&times;</span>
  </div>
  <div class="card">
   <!-- Select Network -->
  <label>Select Network</label>
  <select id="networkSelect">
    <option value="">--Select Network--</option>
    <option value="Globe">Globe</option>
    <option value="Smart">Smart</option>
    <option value="TNT">TNT</option>
    <option value="Sun">Sun</option>
  </select>

  <!-- Country & Mobile Number -->
  <label>Select Country</label>
  <select id="countrySelect">
    <option value="PH">Philippines</option>
  </select>

  <label>Mobile Number</label>
  <input type="text" id="mobile" placeholder="Enter mobile number">

  <!-- Categories Grid -->
  <div id="categoryCards" class="category-grid"></div>

  <!-- Search -->
  <input id="search" placeholder="Search promo" onkeyup="searchPromo()">

  <!-- Promo List -->
  <div id="promo-list"></div>

  <!-- Amount Field -->
  <input type="text" id="amount" name="amount" placeholder="Amount" readonly required>

  <!-- Numeric Keypad -->
  <div class="num-keypad">
    <?php foreach(['1','2','3','4','5','6','7','8','9','0','.','⌫'] as $k){
      echo "<button type='button' class='key'>$k</button>";
    } ?>
  </div>

  <button class="btn" onclick="buyLoad()">Buy Load</button>
</div>
</div>

<script>
// Realistic extended promos
const promos = [
  // ----------------- Globe -----------------
  {network:"Globe", category:"Go+", code:"GO20", amount:20},
  {network:"Globe", category:"Go+", code:"GO50", amount:50},
  {network:"Globe", category:"Go+", code:"GO99", amount:99},
  {network:"Globe", category:"Go+", code:"GO149", amount:149},
  {network:"Globe", category:"Go+", code:"GO299", amount:299},

  {network:"Globe", category:"Unli", code:"UNLI199", amount:199},
  {network:"Globe", category:"Unli", code:"UNLI299", amount:299},
  {network:"Globe", category:"Unli", code:"UNLI399", amount:399},

  {network:"Globe", category:"AllData", code:"ALLDATA50", amount:50},
  {network:"Globe", category:"AllData", code:"ALLDATA100", amount:100},
  {network:"Globe", category:"AllData", code:"ALLDATA299", amount:299},

  {network:"Globe", category:"Talk", code:"TALK30", amount:30},
  {network:"Globe", category:"Talk", code:"TALK50", amount:50},

  {network:"Globe", category:"Text", code:"TXT50", amount:50},
  {network:"Globe", category:"Text", code:"TXT100", amount:100},

  // ----------------- Smart -----------------
  {network:"Smart", category:"AllData", code:"SMART50", amount:50},
  {network:"Smart", category:"AllData", code:"SMART100", amount:100},
  {network:"Smart", category:"AllData", code:"SMART200", amount:200},
  {network:"Smart", category:"AllData", code:"SMART300", amount:300},

  {network:"Smart", category:"Unli", code:"UNLISM50", amount:50},
  {network:"Smart", category:"Unli", code:"UNLISM99", amount:99},
  {network:"Smart", category:"Unli", code:"UNLISM199", amount:199},

  {network:"Smart", category:"Talk", code:"TALKSM20", amount:20},
  {network:"Smart", category:"Talk", code:"TALKSM50", amount:50},

  {network:"Smart", category:"Text", code:"TXTSM50", amount:50},
  {network:"Smart", category:"Text", code:"TXTSM100", amount:100},

  // ----------------- TNT -----------------
  {network:"TNT", category:"AllData", code:"ALLTNT50", amount:50},
  {network:"TNT", category:"AllData", code:"ALLTNT100", amount:100},
  {network:"TNT", category:"Unli", code:"UNLITNT99", amount:99},
  {network:"TNT", category:"Talk", code:"TNT10", amount:10},
  {network:"TNT", category:"Talk", code:"TNT50", amount:50},

  // ----------------- Sun -----------------
  {network:"Sun", category:"Data", code:"SUN20", amount:20},
  {network:"Sun", category:"Data", code:"SUN50", amount:50},
  {network:"Sun", category:"Data", code:"SUN99", amount:99},
  {network:"Sun", category:"Unli", code:"UNLISUN199", amount:199},
  {network:"Sun", category:"Unli", code:"UNLISUN299", amount:299}
];

const networkSelect = document.getElementById('networkSelect');
const categoryCards = document.getElementById('categoryCards');
const promoList = document.getElementById('promo-list');
const searchInput = document.getElementById('search');
const amountInput = document.getElementById('amount');
const balance = <?php echo $user['Balance']; ?>;

// Populate categories
networkSelect.addEventListener('change', ()=>{
  const net = networkSelect.value;
  categoryCards.innerHTML = '';
  promoList.innerHTML = '';
  searchInput.value = '';
  const categories = [...new Set(promos.filter(p=>p.network===net).map(p=>p.category))];
  categories.forEach(cat=>{
    const card = document.createElement('div');
    card.className = 'category-card';
    card.innerText = cat;
    card.addEventListener('click', ()=> displayPromos(net, cat));
    categoryCards.appendChild(card);
  });
});

// Show promos by category
function displayPromos(network, category){
  promoList.innerHTML = '';
  promos.filter(p=>p.network===network && p.category===category)
    .forEach(p=>{
      const div = document.createElement('div');
      div.className = 'promo';
      div.innerText = p.code + " — ₱" + p.amount;
      div.dataset.amount = p.amount;
      div.addEventListener('click', ()=> amountInput.value = p.amount);
      promoList.appendChild(div);
    });
}

// Search
function searchPromo(){
  const val = searchInput.value.toLowerCase();
  document.querySelectorAll('#promo-list .promo').forEach(p=>{
    p.style.display = p.innerText.toLowerCase().includes(val) ? 'block' : 'none';
  });
}

// Numeric keypad
document.querySelectorAll('.num-keypad .key').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    const val = btn.innerText;
    if(val==='⌫') amountInput.value = amountInput.value.slice(0,-1);
    else amountInput.value += val;
  });
});

// Alert card
function showAlert(msg,type='warning'){
  const card = document.getElementById('alertCard');
  const msgEl = document.getElementById('alertMessage');
  card.style.display='block';
  msgEl.textContent = msg;
  if(type==='error'){ card.style.background='#fee2e2'; card.style.color='#b91c1c'; }
  else{ card.style.background='#d1fae5'; card.style.color='#065f46'; }
  setTimeout(()=>{ card.style.display='none'; },4000);
}

// Submit load
function buyLoad(){
  const net = networkSelect.value;
  const mobile = document.getElementById('mobile').value;
  const amt = parseFloat(amountInput.value);

  if(!net){ showAlert("Select network",'error'); return; }
  if(!mobile){ showAlert("Enter mobile number",'error'); return; }
  if(!amt || amt<=0){ showAlert("Select load amount",'error'); return; }

  if(amt>balance){
    showAlert("Insufficient Balance",'error');
    return;
  }

  // Redirect to buy_load action
  const form = document.createElement('form');
  form.method='POST';
  form.action='../actions/buy_load.php';
  ['amount','network','mobile'].forEach(n=>{
    const inp = document.createElement('input');
    inp.type='hidden'; inp.name=n; inp.value = n==='amount'? amt: n==='network'? net: mobile;
    form.appendChild(inp);
  });
  document.body.appendChild(form);
  form.submit();
}
</script>

<style>
.category-grid{
  display:grid; grid-template-columns:repeat(auto-fill,minmax(100px,1fr));
  gap:10px; margin:10px 0;
}
.category-card{
  padding:12px; background:#2563eb; color:white; border-radius:12px;
  text-align:center; font-weight:bold; cursor:pointer; box-shadow:0 3px 8px rgba(0,0,0,0.1);
  transition:0.2s;
}
.category-card:hover{ transform:scale(1.05);}
.promo{ background:#f3f4f6; padding:10px; margin:5px 0; border-radius:8px; cursor:pointer; transition:0.2s;}
.promo:hover{ background:#2563eb; color:white; }
.num-keypad{ display:grid; grid-template-columns:repeat(3,1fr); gap:5px; margin:10px 0;}
.num-keypad button{ padding:12px; font-size:16px; border-radius:8px; background:#e5e7eb; border:none; cursor:pointer;}
.num-keypad button:hover{ background:#2563eb; color:white;}
.alert-card{
  position:fixed; top:50%; left:50%; transform:translate(-50%,-50%);
  background:#fef3c7; color:#92400e; padding:20px; border-radius:12px;
  box-shadow:0 5px 15px rgba(0,0,0,0.2); z-index:9999;
}
.close-alert{ float:right; cursor:pointer; font-weight:bold;}
</style>
<?php include 'footer.php'; ?>