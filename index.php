<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Basic Canteen Ordering System</title>

    <link rel="stylesheet" href="css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- TOP COLLEGE HEADER -->

    <div class="top-header">
        <img src="images/college_header.png" alt="College Header">
    </div>


    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">
            Smart Canteen
        </div>

        <ul class="nav-links">

            <?php if(isset($_SESSION['user_id'])) { ?>

              <li>
                 <a href="#">Welcome ! <?php echo $_SESSION['user_name']; ?></a>
              </li>

            <li><a href="#">Home</a></li>

            <!--<li><a href="#menu">Menu</a></li>--> <!--STATIC BUTTON-->
             
            <li><a href="menu.php">Menu</a></li>

            <li><a href="track_order.php">Track Order</a></li>

            

              <li>
                 <a href="logout.php">Logout</a>
              </li>

          <?php } else { ?>

              <li><a href="login.php">Login</a></li>

              <li><a href="signup.php">Signup</a></li>

<?php } ?>

            

            

            <li><a href="admin/admin_login.php">Admin</a></li>

        </ul>

    </nav>

<?php
if(isset($_SESSION['success']))
{
    echo "<p style='color:green; background:#e6ffe6; padding:10px; text-align:center; font-weight:bold; margin:10px 0'>"
        . $_SESSION['success'] .
    "</p>";

    unset($_SESSION['success']);
}
?>
    
    


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="overlay"></div>

        <div class="hero-content">

            <h1>
                Basic Canteen Ordering System
            </h1>

            <p>
                Fresh Food • Faster Service • Live Order Tracking
            </p>

            <div class="hero-buttons">

                <!--<a href="#menu" class="btn"> <!--STATIC BUTTON-->
                    Explore Menu
                </a>-->
   
                <a href="menu.php" class="btn">
                    Explore Menu
                </a>


                <a href="track_order.php" class="btn btn-secondary">
                    Track Order
                </a>

            </div>

        </div>

    </section>


    <!-- MENU SECTION -->

    <section class="menu-section" id="menu">

        <h2>Popular Food Items</h2>

        <div class="food-container">

            <div class="food-card">

                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=1000&auto=format&fit=crop" alt="Burger">

                <h3>Burger</h3>

                <p>₹120</p>

                <a href="menu.php">
                    <button>Order Now</button>
                </a>


            </div>


            <div class="food-card">

                <img src="https://images.unsplash.com/photo-1521305916504-4a1121188589?q=80&w=1000&auto=format&fit=crop" alt="Fries">

                <h3>French Fries</h3>

                <p>₹90</p>
                <a href="menu.php">
                    <button>Order Now</button>
                </a>
            </div>


            <div class="food-card">

                <img src="https://images.unsplash.com/photo-1572490122747-3968b75cc699?q=80&w=1000&auto=format&fit=crop" alt="Coffee">

                <h3>Cold Coffee</h3>

                <p>₹80</p>

                <a href="menu.php">
                    <button>Order Now</button>
                </a>


            </div>

        </div>

    </section>


    <!-- TRACK ORDER SECTION -->
    <!-- SYSTEM OVERVIEW SECTION -->

<section class="track-section">

    <h2> System Overview</h2>

    <p>Smart Canteen performance at a glance</p>
    
    <div class="stats-container">

    

        <div>
            <h3>500+</h3>
            <p>Orders Served</p>
        </div>

        <div>
            <h3>120+</h3>
            <p>Daily Users</p>
        </div>

        <div>
            <h3>10 min</h3>
            <p>Avg Waiting Time Reduced</p>
        </div>

    </div>

</section>

    


    <!-- FOOTER -->

    <footer>

        <p>
            Basic Canteen Ordering System © 2026
        </p>

    </footer>

</body>
</html>