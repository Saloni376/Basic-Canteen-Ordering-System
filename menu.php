/*<?php
require_once "includes/auth_check.php";
?>*/
<?php
require_once "includes/auth_check.php";
require_once "includes/db_connect.php";

$foods = mysqli_query($conn,
"SELECT * FROM food_items
WHERE item_availability='Available'
ORDER BY item_category ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Canteen System - Clean Version</title>

<style>
body{
  font-family:Arial;
  margin:0;
  padding:0;
  background:url('background.jpg') no-repeat center center fixed;
  background-size:cover;
}

.header{
  margin:0;
  padding:0;
}

/* HEADER IMAGE */
.header img{
  width:100%;
  height:150px;
  object-fit:cover;
  display:block;
  
  
  
  
}

/* NAVBAR */
/* NAVBAR */
.navbar{
  background:rgba(0,0,0,0.88);

  padding:8px 25px;

  display:flex;
  justify-content:space-between;
  align-items:center;

  position:sticky;
  top:0;
  z-index:999;

  backdrop-filter:blur(6px);
}

/* LOGO */
.logo{
  color:white;
  font-size:20px;
}

/* NAV LINKS */
.nav-links{
  display:flex;
  gap:12px;
}

/* LINKS */
.nav-links a{
  color:white;
  text-decoration:none;

  padding:7px 14px;

  border-radius:8px;

  transition:0.3s ease;

  font-weight:bold;

  display:inline-block;
}

/* HOVER */
.nav-links a:hover{
  background:#ff9800;

  transform:translateY(-2px);

  box-shadow:0 5px 15px rgba(255,152,0,0.5);
}

/* SEARCH */
.search-box{
  text-align:center;
  margin:20px auto;
  background:rgba(255,255,255,0.75);
  backdrop-filter:blur(5px);
  width:70%;
  padding:15px;
  border-radius:12px;
}

.search-box input{
  width:60%;
  padding:10px;
  border:1px solid #ccc;
}

.search-box button{
  padding:10px 18px;
  border:none;
  background:#ff9800;
  color:white;
  cursor:pointer;
  border-radius:5px;
  margin-left:5px;
  font-weight:bold;
}

.search-box button:hover{
  background:#e68900;
}

/* CATEGORY */
.category{
  margin:20px;
  background:rgba(255,255,255,0.9);
  padding:10px;
  border-radius:10px;
}

.category h2{
  background:#333;
  color:white;
  padding:10px;
  border-radius:5px;
}

/* ITEMS */
.items{
  display:flex;
  flex-wrap:wrap;
  gap:15px;
}

.card{
  background:rgba(255,255,255,0.92);
  width:180px;
  border-radius:12px;
  overflow:hidden;
  text-align:center;
  padding-bottom:10px;
  transition:0.3s;
  box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

.card:hover{
  transform:translateY(-5px);
}

.card img{
  width:100%;
  height:140px;
  object-fit:cover;
  display:block;
}

.card button{
  margin-top:8px;
  padding:8px 14px;
  border:none;
  background:#ff9800;
  color:white;
  border-radius:6px;
  cursor:pointer;
  font-weight:bold;
}

.card button:hover{
  background:#e68900;
}

.card p{
  font-weight:bold;
  margin:10px 0 5px;
}

/* CART */
.cart{
  background:white;
  margin:20px;
  padding:15px;
  border-radius:10px;
}

/* RECEIPT */
/* RECEIPT OVERLAY */
#receiptOverlay{
  display:none;
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.6);
  z-index:999;
}

/* RECEIPT BOX */
#receipt{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  background:white;
  width:350px;
  padding:25px;
  border-radius:15px;
  box-shadow:0 0 20px rgba(0,0,0,0.4);
  animation:popup 0.3s ease;
}

/* CLOSE BUTTON */
.close-btn{
  float:right;
  border:none;
  background:red;
  color:white;
  padding:5px 10px;
  border-radius:5px;
  cursor:pointer;
}

/* ANIMATION */
@keyframes popup{
  from{
    transform:translate(-50%,-60%);
    opacity:0;
  }
  to{
    transform:translate(-50%,-50%);
    opacity:1;
  }
}
</style>
</head>

<body>

<!--  HEADER IMAGE -->
<div class="header">
  <img src="college_header.png" />
</div>

<!--NAVBAR-->

<div class="navbar">

  <div class="logo">
    <b>CANTEEN SYSTEM</b>
  </div>

  <div class="nav-links">
    
    <a href="index.php">Home</a>

    <a href="track_order.php">Track Order</a>

  </div>

</div>




<!-- SEARCH -->
<div class="search-box">

  <input 
    type="text" 
    id="search" 
    placeholder="Search food..."
    onkeyup="filterItems()"
  >

  <button onclick="filterItems()">Search</button>

</div>

<!-- CART -->
<div class="cart">
<h2> Cart</h2>
<div id="cartList"></div>

<h3>Items: <span id="count">0</span></h3>
<h3>Total: ₹<span id="total">0</span></h3>

<h3> Pickup Slot (8AM–10PM | 7 Days)</h3>
<select id="pickup">
  <option>Mon 8-10</option>
  <option>Tue 10-12</option>
  <option>Wed 12-2</option>
  <option>Thu 2-4</option>
  <option>Fri 4-6</option>
  <option>Sat 6-8</option>
  <option>Sun 8-10</option>
</select>

<br><br>
<button onclick="placeOrder()">Place Order</button>
</div>

<!--  MENU CONTENT (YOUR FULL 9 CATEGORIES GO HERE - unchanged logic) -->
<!-- ================= MENU ================= -->


<div id="menu">

<?php

$current_category = "";

while($row = mysqli_fetch_assoc($foods))
{

    if($current_category != $row['item_category'])
    {

        if($current_category != "")
        {
            echo "</div></div>";
        }

        $current_category = $row['item_category'];

        echo "
        <div class='category'>
            <h2>".$current_category."</h2>
            <div class='items'>
        ";
    }
?>

<div class="card"
data-name="<?php echo strtolower($row['item_name']); ?>">

    <img src="images/<?php echo $row['item_image']; ?>">

    <p><?php echo $row['item_name']; ?></p>

    <p>₹<?php echo $row['item_price']; ?></p>

    <button onclick="add(
        '<?php echo $row['item_name']; ?>',
        <?php echo $row['item_price']; ?>
    )">
        Add
    </button>

</div>

<?php
}

echo "</div></div>";
?>

</div>




<!--<div id="menu">

<!-- BREAKFAST -->
<div class="category">
<h2>Breakfast</h2>
<div class="items">
<div class="card" data-name="poha"><img src="images/poha.jpeg"/><p>Poha</p><button onclick="add('Poha',30)">Add</button></div>
<div class="card" data-name="upma"><img src="images/upma.jpeg"/><p>Upma</p><button onclick="add('Upma',30)">Add</button></div>
<div class="card" data-name="idli"><img src="images/idli.jpeg"/><p>Idli</p><button onclick="add('Idli',40)">Add</button></div>
<div class="card" data-name="medu vada"><img src="images/Medu.jpeg"/><p>Medu Vada</p><button onclick="add('Medu Vada',40)">Add</button></div>
<div class="card" data-name="misal pav"><img src="images/misal.webp"/><p>Misal Pav</p><button onclick="add('Misal Pav',50)">Add</button></div>
</div>
</div>

<!-- SOUTH INDIAN -->
<div class="category">
<h2>South Indian</h2>
<div class="items">
<div class="card" data-name="masala dosa"><img src="images/masala.jpg"/><p>Masala Dosa</p><button onclick="add('Masala Dosa',60)">Add</button></div>
<div class="card" data-name="plain dosa"><img src="images/plain.jpg"/><p>Plain Dosa</p><button onclick="add('Plain Dosa',50)">Add</button></div>
<div class="card" data-name="uttapam"><img src="images/uttapam.jpeg"/><p>Uttapam</p><button onclick="add('Uttapam',50)">Add</button></div>
<div class="card" data-name="idli sambar"><img src="images/idli.jpeg"/><p>Idli Sambar</p><button onclick="add('Idli Sambar',60)">Add</button></div>
<div class="card" data-name="vada sambar"><img src="images/Medu.jpeg"/><p>Vada Sambar</p><button onclick="add('Vada Sambar',60)">Add</button></div>
</div>
</div>

<!-- PUNJABI -->
<div class="category">
<h2>Punjabi</h2>
<div class="items">
<div class="card" data-name="paneer butter masala"><img src="images/paneer.jpeg"/><p>Paneer Butter Masala</p><button onclick="add('Paneer Butter Masala',120)">Add</button></div>
<div class="card" data-name="chole bhature"><img src="images/chole.jpg"/><p>Chole Bhature</p><button onclick="add('Chole Bhature',80)">Add</button></div>
<div class="card" data-name="dal fry"><img src="images/dal.jpeg"/><p>Dal Fry</p><button onclick="add('Dal Fry',70)">Add</button></div>
<div class="card" data-name="veg kolhapuri"><img src="images/curry.jpeg"/><p>Veg Kolhapuri</p><button onclick="add('Veg Kolhapuri',100)">Add</button></div>
<div class="card" data-name="jeera rice"><img src="images/jeera.jpeg"/><p>Jeera Rice</p><button onclick="add('Jeera Rice',60)">Add</button></div>
</div>
</div>

<!-- MAHARASHTRIAN -->
<div class="category">
<h2>Maharashtrian</h2>
<div class="items">
<div class="card" data-name="vadapav"><img src="images/vada.jpeg"/><p>Vada Pav</p><button onclick="add('Vada Pav',20)">Add</button></div>
<div class="card" data-name="pav bhaji"><img src="images/pavbhaji.jpeg"/><p>Pav Bhaji</p><button onclick="add('Pav Bhaji',60)">Add</button></div>
<div class="card" data-name="sabudana khichdi"><img src="images/khichdi.jpeg"/><p>Sabudana Khichdi</p><button onclick="add('Sabudana Khichdi',50)">Add</button></div>
<div class="card" data-name="pithla bhakri"><img src="images/bhakri.jpeg"/><p>Pithla Bhakri</p><button onclick="add('Pithla Bhakri',70)">Add</button></div>
<div class="card" data-name="misal pav"><img src="images/misal.webp"/><p>Misal Pav</p><button onclick="add('Misal Pav',50)">Add</button></div>
</div>
</div>

<!-- THALI -->
<div class="category">
<h2>Thalis</h2>
<div class="items">
<div class="card" data-name="veg thali"><img src="images/vejthali.jpeg"/><p>Veg Thali</p><button onclick="add('Veg Thali',100)">Add</button></div>
<div class="card" data-name="mini thali"><img src="images/minithali.jpeg"/><p>Mini Thali</p><button onclick="add('Mini Thali',80)">Add</button></div>
<div class="card" data-name="special thali"><img src="images/specialthali.jpeg"/><p>Special Thali</p><button onclick="add('Special Thali',150)">Add</button></div>
</div>
</div>

<!-- RICE -->
<div class="category">
<h2>Rice Items</h2>
<div class="items">
<div class="card" data-name="fried rice">
<img src="images/friedrice.jpeg"/>
<p>Fried Rice</p>
<button onclick="add('Fried Rice',70)">Add</button>
</div>
<div class="card" data-name="plain rice">
<img src="images/plainrice.jpeg"/>
<p>Plain Rice</p>
<button onclick="add('Plain Rice',40)">Add</button>
</div>
<div class="card" data-name="jeera rice">
<img src="images/jeera.jpeg"/>
<p>Jeera Rice</p>
<button onclick="add('Jeera Rice',60)">Add</button>
</div>
<div class="card" data-name="veg biryani">
<img src="images/vejbiryani.jpeg"/>
<p>Veg Biryani</p>
<button onclick="add('Veg Biryani',90)">Add</button>
</div>
<div class="card" data-name="pulav">
<img src="images/pulau.jpeg"/>
<p>Pulav</p>
<button onclick="add('Pulav',70)">Add</button>
</div>

</div>
</div>

<!--Roti & Parathas-->
<div class="category">
<h2>Rotis & Parathas</h2>
<div class="items">
<div class="card" data-name="butter roti">
<img src="images/butterroti.webp"/>
<p>Butter Roti</p>
<button onclick="add('Butter Roti',15)">Add</button>
</div>
<div class="card" data-name="chapati">
<img src="images/chapati.jpeg"/>
<p>Chapati</p>
<button onclick="add('Chapati',10)">Add</button>
</div>
<div class="card" data-name="aloo paratha">
<img src="images/alooparatha.jpeg"/>
<p>Aloo Paratha</p>
<button onclick="add('Aloo Paratha',40)">Add</button>
</div>
<div class="card" data-name="paneer paratha">
<img src="images/paneerparatha.jpeg"/>
<p>Paneer Paratha</p>
<button onclick="add('Paneer Paratha',60)">Add</button>
</div>

</div>
</div>

<!-- SNACKS -->
<div class="category">
<h2>Snacks</h2>
<div class="items">

<div class="card" data-name="samosa">
<img src="images/samosa.jpg"/>
<p>Samosa</p>
<button onclick="add('Samosa',20)">Add</button>
</div>

<div class="card" data-name="vadapav">
<img src="images/vada.jpeg"/>
<p>Vada Pav</p>
<button onclick="add('Vada Pav',20)">Add</button>
</div>
<div class="card" data-name="sandwich">
<img src="images/sandwich.jpeg"/>
<p>Sandwich</p>
<button onclick="add('Sandwich',40)">Add</button>
</div>
<div class="card" data-name="maggi">
<img src="images/maggie.jpg"/>
<p>Maggi</p>
<button onclick="add('Maggi',40)">Add</button>
</div>
<div class="card" data-name="french fries">
<img src="images/fries.jpeg"/>
<p>French Fries</p>
<button onclick="add('French Fries',50)">Add</button>
</div>
<div class="card" data-name="spring roll">
<img src="images/springroll.jpeg"/>
<p>Spring Roll</p>
<button onclick="add('Spring Roll',60)">Add</button>
</div>
</div>
</div>

<!-- DRINKS -->
<div class="category">
<h2>Juices & Milkshakes</h2>
<div class="items">

<div class="card" data-name="mango shake">
<img src="images/mango.jpeg"/>
<p>Mango Shake</p>
<button onclick="add('Mango Shake',50)">Add</button>
</div>
<div class="card" data-name="banana shake">
<img src="images/banana.jpg"/>
<p>Banana Shake</p>
<button onclick="add('Banana Shake',40)">Add</button>
</div>
<div class="card" data-name="cold coffee">
<img src="images/coffee.jpg"/>
<p>Cold Coffee</p>
<button onclick="add('Cold Coffee',50)">Add</button>
</div>
<div class="card" data-name="orange juice">
<img src="images/orange.jpeg"/>
<p>Orange Juice</p>
<button onclick="add('Orange Juice',40)">Add</button>
</div>
<div class="card" data-name="watermelon juice">
<img src="images/watermelon.webp"/>
<p>Watermelon Juice</p>
<button onclick="add('Watermelon Juice',40)">Add</button>
</div>
</div>
</div>-->


<!-- RECEIPT -->
<!-- RECEIPT POPUP -->
<div id="receiptOverlay">

  <div id="receipt">

    <button class="close-btn" onclick="closeReceipt()">✖</button>

    <div id="receiptContent"></div>

  </div>

</div>

<script>
let cart=[];

function add(item,price){
  let f=cart.find(c=>c.item===item);
  if(f) f.qty++;
  else cart.push({item,price,qty:1});
  render();
}

function increase(i){cart.find(c=>c.item===i).qty++;render();}
function decrease(i){
  let c=cart.find(c=>c.item===i);
  c.qty--;
  if(c.qty<=0) cart=cart.filter(x=>x.item!==i);
  render();
}

function render(){
  let list=document.getElementById("cartList");
  list.innerHTML="";
  let total=0,count=0;

  cart.forEach(c=>{
    let sub=c.price*c.qty;
    total+=sub;
    count+=c.qty;

    list.innerHTML+=`
      <div style="margin:5px 0;">
           ${c.item} x${c.qty} = ₹${sub}
        <button onclick="decrease('${c.item}')">-</button>
        <button onclick="increase('${c.item}')">+</button>
      </div>
     `;
  });

  document.getElementById("total").innerText=total;
  document.getElementById("count").innerText=count;
}

function filterItems(){

  let value = document.getElementById("search")
                .value
                .toLowerCase()
                .trim();

  let cards = document.querySelectorAll(".card");

  cards.forEach(card => {

    let foodName = card.dataset.name.toLowerCase();

    if(foodName.includes(value)){
      card.style.display = "";
    }
    else{
      card.style.display = "none";
    }

  });
}

async function placeOrder(){
  let slot=document.getElementById("pickup").value;
  let date=new Date().toLocaleDateString('en-GB');

  if(cart.length>25){
    alert("Slot full");
    return;
  }

  //await sirf async function ke andar hi chal sakta hai
   
  let response = await fetch("order.php",{
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body:JSON.stringify({cart,slot,date})
  });

  let data = await response.json();
  
  document.getElementById("receiptOverlay").style.display="block";

  let html="<h3> ORDER SUMMARY</h3>";

/* TOKEN NUMBER */
html += `
    <p>
      <b>Your Token Number:</b> 
      <span style="color:green; font-size:22px;">
        ${data.token_number}
      </span>
    </p>
  `;

  cart.forEach(c=>{
    html+=` ${c.item} x${c.qty} = ₹${c.price*c.qty}<br>`;
  });

  html+=`
    <hr>
    Total: ₹${document.getElementById("total").innerText}
    <br>${slot}
    <br>${date}
  `;

 
  document.getElementById("receiptContent").innerHTML=html;

   cart=[];
  render();
}


  

function closeReceipt(){
  document.getElementById("receiptOverlay").style.display="none";
}
</script>

</body>
</html>