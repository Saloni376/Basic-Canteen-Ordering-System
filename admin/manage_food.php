<?php
session_start();
include '../includes/db_connect.php';

$message = "";

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

/* ADD FOOD */
if(isset($_POST['add_food'])){
    $name = $_POST['item_name'];
    $price = $_POST['item_price'];
    $category = $_POST['item_category'];
    $availability = $_POST['item_availability'];

    $image = time()."_".$_FILES['item_image']['name'];
    $tmp = $_FILES['item_image']['tmp_name'];

    move_uploaded_file($tmp, "../images/".$image);

    mysqli_query($conn,"INSERT INTO food_items 
    (item_name,item_category,item_price,item_image,item_availability)
    VALUES('$name','$category','$price','$image','$availability')");

    $_SESSION['food_msg'] = "Food item added successfully!";
    header("Location: manage_food.php");
    exit();
}

/* DELETE FOOD */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM food_items WHERE food_id=$id");
  
    $_SESSION['food_msg'] = "Food item deleted successfully!";
    header("Location: manage_food.php");
    exit();
}

/* EDIT FOOD */
if(isset($_POST['update_food'])){
    $id = $_POST['food_id'];
    $price = $_POST['item_price'];
    $availability = $_POST['item_availability'];

    mysqli_query($conn,"UPDATE food_items 
    SET item_price='$price', item_availability='$availability'
    WHERE food_id=$id");
   
    $_SESSION['food_msg'] = "Food item updated successfully!";
    header("Location: manage_food.php");
    exit();
}
/* FETCH FOOD */
$foods = mysqli_query($conn,"SELECT * FROM food_items ORDER BY food_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Food</title>
<link rel="stylesheet" href="admin_bg.css">

<style>

input, button{
    box-sizing: border-box;
}

body{
    margin:0;
    font-family:Poppins,Arial;
    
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
    font-weight:600;
}

.navbar a{
    color:#ffb703;
    margin-left:15px;
    text-decoration:none;
}

.navbar a:hover{
    color:white;
}

/* FORM */
.form-box{
    width:80%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

input,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    padding:10px 20px;
    background:#111;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#ffb703;
    color:#111;
    transform:translateY(-2px);
}

/* TABLE */
table{
    width:90%;
    margin:30px auto;
    background:white;
    border-collapse:collapse;
}

th{
    background:#111;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
}

img{
    width:60px;
    height:60px;
    object-fit:cover;
}

a.delete{
    color:red;
    text-decoration:none;
    font-weight:bold;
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
        <a href="manage_food.php">Food Items</a>
        <a href="admin_logout.php">Logout</a>
    </div>
</div>

<?php if(isset($_SESSION['food_msg'])){ ?>
    <p style="text-align:center;color:green;font-weight:bold;">
        <?php echo $_SESSION['food_msg']; 
        unset($_SESSION['food_msg']); ?>
    </p>
<?php } ?>

<!-- ADD FOOD FORM -->
<div class="form-box">

<h3>Add Food Item</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="item_name" placeholder="Food Name" required>

<input type="text" name="item_price" placeholder="Price" required>

<input type="text" name="item_category" placeholder="Category">

<select name="item_availability">
    <option>Available</option>
    <option>Not Available</option>
</select>

<input type="file" name="item_image" required>

<button name="add_food">Add Food</button>

</form>
</div>

<!-- FOOD TABLE -->
<table>
<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Availability</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($foods)){ ?>
<tr>

<td>
<?php 
if(empty($row['item_image'])){
    echo "No Image";
} else {
?>
    <img src="../images/<?php echo $row['item_image']; ?>">
<?php } ?>
</td>
<td><?php echo $row['item_name']; ?></td>
<td>₹<?php echo $row['item_price']; ?></td>
<td><?php echo $row['item_category']; ?></td>
<td><?php echo $row['item_availability']; ?></td>

<td>

<a class="delete" 
onclick="return confirm('Are you sure you want to delete this item?');"
href="?delete=<?php echo $row['food_id']; ?>">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>



</body>
</html>