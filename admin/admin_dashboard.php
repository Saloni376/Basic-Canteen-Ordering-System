<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* STATUS UPDATE */
if(isset($_GET['update_status'])){
    $order_id = $_GET['order_id'];
    $status = $_GET['status'];

    mysqli_query($conn, "UPDATE orders SET order_status='$status' WHERE order_id='$order_id'");

    $_SESSION['status_msg'] = "Order updated to $status";
    header("Location: admin_dashboard.php");
    exit();
}

/* STATS */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM orders"))['c'];
$preparing = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM orders WHERE order_status='Preparing'"))['c'];
$ready = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM orders WHERE order_status='Ready'"))['c'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM orders WHERE order_status='Delivered'"))['c'];

/* ORDERS */
/*$orders = mysqli_query($conn,"SELECT * FROM orders ORDER BY order_id DESC");*/
$orders = mysqli_query($conn,"
SELECT orders.*, users.user_name 
FROM orders 
JOIN users ON orders.user_id = users.user_id 
ORDER BY orders.order_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="admin_bg.css">

<style>
body{
    margin:0;
    font-family:Poppins, Arial;
    
}

/* HEADER */
.header img{
    width:100%;
    height:160px;
    object-fit:cover;
    display:block;
}

/* NAVBAR */
.navbar{
    background: linear-gradient(90deg, #111, #1f1f1f);
    color:white;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.navbar a{
    color:#ffb703;
    margin-left:15px;
    text-decoration:none;
    font-weight:600;
}

.navbar a:hover{
    color:white;
}

/* PAGE TITLE */
.title{
    text-align:center;
    margin-top:20px;
    font-size:24px;
    font-weight:600;
    color:#222;
}

/* STATS CARDS */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    padding:20px 40px;
}

.card{
    background: linear-gradient(135deg, #ffffff, #f8f9ff);
    border-radius:16px;
    padding:25px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:4px;
    background:linear-gradient(90deg,#ffb703,#2196f3,#4caf50);
}

.card:hover{
    transform:translateY(-6px);
}

/* TABLE */
table{
    width:95%;
    margin:30px auto;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

th{
    background:#111;
    color:white;
    padding:14px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f9f9f9;
}

.login-msg{
    text-align:center;
    margin:10px auto;
    padding:10px 18px;
    width:fit-content;
    background: rgba(0, 200, 100, 0.85);
    color:white;
    border-radius:8px;
    font-weight:600;
}

/* STATUS BADGES */
.status-msg{
    text-align:center;
    margin:15px auto;
    padding:10px 18px;

    width:fit-content;
    max-width:80%;

    background: rgba(0,0,0,0.65);
    color:#fff;

    border-radius:8px;
    font-weight:600;

    backdrop-filter: blur(6px);
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}
.status-msg.ready{
    background: rgba(33,150,243,0.7);
}

.status-msg.delivered{
    background: rgba(76,175,80,0.7);
}

.status-msg.preparing{
    background: rgba(255,183,3,0.7);
}

/* ACTION BUTTONS */
a.action{
    padding:5px 10px;
    margin:2px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
}

a.prep{background:#ffb703;color:#000;}
a.readyBtn{background:#2196f3;color:#fff;}
a.done{background:#4caf50;color:#fff;}
</style>
</head>

<body>

<div class="header">
    <img src="../images/college_header.png">
</div>

<div class="navbar">
    <div><b>Admin</b> - <?php echo $_SESSION['admin_username']; ?></div>
    <div>
        <a href="../index.php">Home</a>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_food.php">Food Items</a>
        <a href="admin_logout.php">Logout</a>
    </div>
</div>

<!-- LOGIN SUCCESS -->
<?php if(isset($_SESSION['admin_success'])){ ?>
    <p class="login-msg">
        <?php echo $_SESSION['admin_success']; unset($_SESSION['admin_success']); ?>
    </p>

    
<?php } ?>

<!-- STATUS MESSAGE -->
<?php if(isset($_SESSION['status_msg'])){ ?>
    <p class="status-msg">
        <?php echo $_SESSION['status_msg']; unset($_SESSION['status_msg']); ?>
    </p>
<?php } ?>


<!-- STATS -->
<div class="title"> Admin Dashboard Overview</div>

<div class="stats">

    <div class="card">
           Total Orders
        <h2><?php echo $total; ?></h2>
    </div>

    <div class="card">
            Preparing
        <h2><?php echo $preparing; ?></h2>
    </div>

    <div class="card">
            Ready
        <h2><?php echo $ready; ?></h2>
    </div>

    <div class="card">
            Delivered
        <h2><?php echo $delivered; ?></h2>
    </div>

</div>

<!-- ORDERS TABLE -->
<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Token</th>
    <th>Total</th>
    <th>Pickup</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($orders)){?>
<tr>
    <td><?php echo $row['order_id']; ?></td>
    <td><?php echo $row['user_name']; ?></td>
    <td><?php echo $row['token_number']; ?></td>
    <td><?php echo $row['total_price']; ?></td>
    <td><?php echo $row['pickup_time']; ?></td>
    <td><?php echo $row['order_date']; ?></td>

    <td class="<?php echo strtolower($row['order_status']); ?>">
        <?php echo $row['order_status']; ?>
    </td>

    <td>
        <a class="action prep" href="?update_status=1&order_id=<?php echo $row['order_id']; ?>&status=Preparing">Preparing</a>

        <a class="action readyBtn" href="?update_status=1&order_id=<?php echo $row['order_id']; ?>&status=Ready">Ready</a>

        <a class="action done" href="?update_status=1&order_id=<?php echo $row['order_id']; ?>&status=Delivered">Delivered</a>
    </td>
    
</tr>
<?php } ?>

</table>
<script>

setTimeout(() => {

    let messages = document.querySelectorAll(
        ".login-msg, .status-msg, .logout-msg"
    );

    messages.forEach(function(msg){
        msg.style.display = "none";
    });

    
    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );

}, 2000);

</script>




</body>
</html>

</body>
</html>