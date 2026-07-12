<?php
session_start();
include '../includes/db_connect.php';

$message = "";

if(isset($_POST['login']))
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password))
    {
        $message = "All fields are required!";
    }
    else
    {
        $query = "SELECT * FROM admin 
                  WHERE admin_username='$username' 
                  AND admin_password='$password'";

        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1)
        {
            $admin = mysqli_fetch_assoc($result);

            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['admin_username'];

            
            $_SESSION['admin_success'] = "Login successful!";
            header("Location: admin_dashboard.php");
            exit();
            
        }
        else
        {
            $message = "Invalid admin credentials!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Smart Canteen</title>
    <link rel="stylesheet" href="admin_bg.css">

    <style>
    input, button{
    box-sizing: border-box;
}
    body{
        font-family: 'Poppins', Arial;
        margin: 0;
        
        color: white;
        
    }

    /* HEADER */
    .header img{
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-bottom: 3px solid #ffb703;
        display:block;
    }

    /* NAVBAR */
    .navbar{
        background: rgba(0,0,0,0.9);
        color: white;
        padding: 15px 25px;

        display: flex;
        justify-content: space-between;
        align-items: center;

        font-family: Poppins, Arial;
}

     .navbar a{
         color: #ffb703;
         text-decoration: none;
         margin-left: 15px;
         font-weight: bold;
}

     .navbar a:hover{
         color: white;
}
    

    /* LOGIN CONTAINER */
    .container{
        width: 360px;
        margin: 90px auto;
        padding: 35px 30px;

        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);

        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.55);

        border: 1px solid rgba(255,255,255,0.2);
    }

    h2{
        text-align: center;
        margin-bottom: 25px;
        color: #ffb703;
        letter-spacing: 1px;
        font-size: 22px;
    }

    input{
        width: 100%;
        padding: 14px 12px;
        margin: 12px 0;

        border: none;
        border-radius: 10px;

        outline: none;
        background: rgba(255,255,255,0.95);
        font-size: 14px;
        
    }

    button{
        width: 100%;
        padding: 14px;
        margin-top: 10px;
        

        background: linear-gradient(90deg, #ffb703, #fb8500);
        border: none;
        border-radius: 10px;

        color: black;
        font-weight: bold;
        font-size: 15px;
        cursor: pointer;

        transition: 0.3s;
    }

    button:hover{
        transform: scale(1.03);
    }

    .msg{
        color: #ff4d4d;
        text-align: center;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .logout-msg{
    text-align:center;
    margin:10px auto;
    padding:10px 18px;
    width:fit-content;

    background: rgba(255, 50, 50, 0.85);
    color:white;

    border-radius:8px;
    font-weight:600;

    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

    @keyframes fadeIn{
    from {opacity:0; transform:translateY(-10px);}
    to {opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <img src="../images/college_header.png">
</div>

<!-- NAVBAR -->
    
<div class="navbar">
     
<div>
    <b>Admin Panel</b>

    <?php
    if(isset($_SESSION['admin_username']))
    {
        echo " - " . $_SESSION['admin_username'];
    }
    ?>
</div>

<div>

    <a href="../index.php">Home</a>

    <?php
    if(isset($_SESSION['admin_username']))
    {
    ?>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    <?php
    }
    else
    {
    ?>
        <a href="admin_login.php">Login</a>
    <?php
    }
    ?>

</div>

</div>

<?php if(isset($_GET['logout']) && $_GET['logout'] == "success"){ ?>
    <p class="logout-msg">
        Logout successful!
    </p>
     
    
    
<?php } ?>

<!-- LOGIN BOX -->
<div class="container">

    <h2>Admin Login</h2>

    <?php if($message != "") { ?>
        <p class="msg"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Admin Username">

        <input type="password" name="password" placeholder="Password">

        <button type="submit" name="login">Login</button>

    </form>

</div>

<script>

setTimeout(() => {

    let messages = document.querySelectorAll(
        ".login-msg, .status-msg, .logout-msg, .msg"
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