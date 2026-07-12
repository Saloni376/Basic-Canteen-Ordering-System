<?php
session_start();
include 'includes/db_connect.php';

$message = "";

if(isset($_POST['login']))
{
    $prn = strtoupper(trim($_POST['prn']));
    $password = trim($_POST['password']);

    // PROFESSIONAL LOGIN VALIDATIONS

    if(empty($prn))
    {
        $message = "PRN number is required!";
    }

    elseif(!preg_match("/^[A-Z0-9]{10}$/", $prn))
    {
        $message = "PRN must contain exactly 10 uppercase letters/numbers without spaces!";
    }

    elseif(empty($password))
    {
        $message = "Password is required!";
    }

    else
    {
        // CHECK USER USING PRN

        $query = "SELECT * FROM users WHERE prn_number='$prn'";

        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) == 1)
        {
            $user = mysqli_fetch_assoc($result);

            // PASSWORD VERIFICATION

            if($user['user_password'] == $password)
            {
                // SESSION START (LOGIN SUCCESS)

                $_SESSION['user_id'] = $user['user_id'];

                $_SESSION['user_name'] = $user['user_name'];

                $_SESSION['user_email'] = $user['user_email'];

                $_SESSION['success'] = "Login successful! Welcome!";

                header("Location: index.php");

                exit();
            }

            else
            {
                $message = "Incorrect password!";
            }
        }

        else
        {
            $message = "PRN not registered! Please signup first.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Canteen System</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- ADD THIS -->
<div class="top-header">
    <img src="images/college_header.png">
</div>

<nav class="navbar">
    <div class="logo">Smart Canteen</div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
    </ul>

    
</nav>





<div class="login-container">

    <form method="POST" class="signup-form">

        <h2>Login</h2>

        <?php if(!empty($message)) { ?>
           <p class="message">
               <?php echo $message; ?>
           </p>
       <?php } ?>

       

        <input type="text" name="prn" placeholder="Enter PRN">

        <input type="password" name="password" placeholder="Enter Password">

        

        <button type="submit" name="login">
            Login
        </button>

    
        <div style="height:45px;"></div>
        <p class="login-link">
            Don't have an account?
            <a href="signup.php">Signup</a>
        </p>

        


    </form>
    

</div>

</body>
</html>