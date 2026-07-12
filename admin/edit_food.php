<?php 
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* VALIDATE ID */
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: manage_food.php");
    exit();
}

$id = intval($_GET['id']);

/* FETCH CURRENT DATA */
$result = mysqli_query($conn,"SELECT * FROM food_items WHERE food_id=$id");

if(mysqli_num_rows($result) == 0){
    $_SESSION['food_msg'] = "Invalid food item!";
    header("Location: manage_food.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

/* UPDATE FOOD */
if(isset($_POST['update_food'])){

    $price = $_POST['item_price'];
    $availability = $_POST['item_availability'];

    mysqli_query($conn,"UPDATE food_items SET 
        item_price='$price',
        item_availability='$availability'
        WHERE food_id=$id
    ");

    $_SESSION['food_msg'] = "Food item updated successfully!";
    header("Location: manage_food.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Food</title>

<style>
body{
    margin:0;
    font-family:Poppins,Arial;
    background:#f3f5f9;
}

/* HEADER */
.header img{
    width:100%;
    height:160px;
    object-fit:cover;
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
    text-decoration:none;
    margin-left:15px;
    font-weight:600;
}

/* CONTAINER */
.container{
    width:38%;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* TITLE */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* IMAGE */
.img-box{
    text-align:center;
    margin-bottom:15px;
}

.img-box img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:12px;
    border:2px solid #eee;
}

/* FORM */
label{
    font-weight:600;
}

input,select{
    width:100%;
    padding:10px;
    margin:8px 0 15px;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    background:#111;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#333;
}
</style>
</head>

<body>

<div class="header">
    <img src="../images/college_header.png">
</div>

<div class="navbar">
    <div><b>Admin</b> - <?php echo $_SESSION['admin_username']; ?></div>
    <div>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_food.php">Back</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>Edit Food Item</h2>

<div class="img-box">
    <?php if(!empty($row['item_image'])) { ?>
        <img src="../images/<?php echo $row['item_image']; ?>">
    <?php } else { ?>
        <p>No Image Available</p>
    <?php } ?>
</div>

<form method="POST">

<label>Price</label>
<input type="text" name="item_price" value="<?php echo $row['item_price']; ?>">

<label>Availability</label>
<select name="item_availability">

    <option value="Available" 
    <?php if($row['item_availability']=="Available") echo "selected"; ?>>
    Available
    </option>

    <option value="Not Available" 
    <?php if($row['item_availability']=="Not Available") echo "selected"; ?>>
    Not Available
    </option>

</select>

<button name="update_food">Update Food</button>

</form>

</div>

</body>
</html>