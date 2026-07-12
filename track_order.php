<?php
require_once "includes/auth_check.php";

require_once "includes/db_connect.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Order - Smart Canteen</title>

    <style>
        body{
            font-family: Arial;
            margin: 0;
            padding: 0;

            /*  BACKGROUND IMAGE ADDED */
            background: url('images/background.jpg') no-repeat center center fixed;
            background-size: cover;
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


       .navbar{
    background: rgba(0,0,0,0.88);

    padding: 6px 20px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    backdrop-filter: blur(6px);

    position: sticky;
    top: 0;
    z-index: 999;
}

/* LOGO */
.logo{
    color: white;
    font-size: 24px;
    letter-spacing: 1px;
}

/* NAV LINKS */
.nav-links{
    display: flex;
    gap: 15px;
}

/* LINKS */
.nav-links a{
    color: white;
    text-decoration: none;

    padding: 10px 18px;

    border-radius: 8px;

    transition: 0.3s ease;

    font-weight: bold;

    display: inline-block;
}

/* HOVER EFFECT */
.nav-links a:hover{
    background: #ff9800;

    transform: translateY(-2px);

    box-shadow: 0 5px 15px rgba(255,152,0,0.5);
}

        /*  animation EFFECT CONTAINER */
        .container{
            width: 45%;
            margin: 40px auto;
            
            padding: 35px 40px;

            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(12px);

            border: 1px solid rgba(255,255,255,0.3);

            border-radius: 18px;

            box-shadow:
            0 10px 30px rgba(0,0,0,0.25);

            

            transition: 0.3s ease;
}

         /* HOVER EFFECT */
        .container:hover{
              transform: translateY(-5px) ;

              box-shadow:
              0 15px 40px rgba(0,0,0,0.3);

               box-shadow: 0 15px 40px rgba(0,0,0,0.35);
}

        h2{
            text-align: center;
            color: #222;
        }

        input{
           width: 100%;
           padding: 14px;
           margin: 12px 0;

           border: 1px solid #ccc;
           border-radius: 10px;
    
           font-size: 15px;

           box-sizing: border-box;

           
}

         /* INPUT FOCUS */
         input:focus{
             border-color: #cbd5e1;

             transform: scale(1.02);

             box-shadow: 0 0 8px rgba(203,213,255,0.4);
             outline:none;
}

        button{
    width: 100%;
    padding: 14px;

    background: linear-gradient(45deg,#ff9800,#ff5722);

    color: white;

    border: none;
    border-radius: 10px;

    cursor: pointer;

    font-size: 15px;
    font-weight: bold;

    transition: 0.3s ease;
}

/* BUTTON HOVER */
button:hover{
    background: #333;
    transform: scale(1.02);

    
}

        /*  RESULT CARD UPGRADE */
        .result{
            margin-top: 20px;
            padding: 20px;
            border-radius: 12px;

            background: #ffffff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

            border-left: 6px solid green;
        }

        .result h3{
            margin-bottom: 10px;
        }

        /*  STATUS BADGE */
        .status{
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            background: orange;
            color: white;
            font-size: 12px;
            margin-top: 5px;
        }

    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="images/college_header.png" alt="Header">
</div>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <b>Smart Canteen</b>
    </div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
    </div>

</div>

<!-- TRACK UI -->
<div class="container">

    <h2> Track Your Order</h2>

    <form method="POST">
        <input type="text" name="token" placeholder="Enter Token Number" required>
        <button type="submit">Track Order</button>
    </form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $token = $_POST['token'];

    $query = "SELECT * FROM orders WHERE token_number = '$token'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $order = mysqli_fetch_assoc($result);

        $order_id = $order['order_id'];

        $item_query = "
        SELECT 
        food_items.item_name,
        order_items.quantity,
        order_items.subtotal
        FROM order_items
        JOIN food_items 
        ON order_items.food_id = food_items.food_id
        WHERE order_items.order_id = '$order_id'
        ";

        $item_result = mysqli_query($conn, $item_query);
        echo "<br>";

        echo "Date: " . $order['order_date'] . "<br>";

        echo "<hr>";
        echo "<h3>Order Summary</h3>";

        while($item = mysqli_fetch_assoc($item_result)){

            echo "
                <div style='margin-bottom:8px;'>

                    <b>" . $item['item_name'] . "</b>

                    x " . $item['quantity'] . "

                    = ₹" . $item['subtotal'] . "

                 </div>
            ";
        }
        echo "<div class='result'>";
        echo "<h3> Order Details</h3>";

        echo "Token: <b>" . $order['token_number'] . "</b><br>";

        echo "Status: <span class='status'>" . $order['order_status'] . "</span><br><br>";

        echo "Pickup Time: " . $order['pickup_time'] . "<br>";
        echo "Total: ₹" . $order['total_price'] . "<br>";
        echo "Date: " . $order['order_date'] . "<br>";

        echo "</div>";

    } else {
        echo "<p style='color:red; text-align:center;'>Invalid Token Number</p>";
    }
}
?>

</div>

</body>
</html>