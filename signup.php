<?php

include 'includes/db_connect.php';

//  PROFESSIONAL VALIDATIONS

$message = "";

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $prn = $_POST['prn'];


    //  PROFESSIONAL VALIDATIONS

    $name = trim($name);
    $email = trim($email);
    $password = trim($password);
    $phone = trim($phone);

    // PRN AUTO UPPERCASE + REMOVE SPACES
    $prn = strtoupper(trim($prn));


    if(empty($name))
    {
        $message = "Name is required!";
    }

    elseif(strlen($name) < 3)
    {
        $message = "Name must contain at least 3 characters!";
    }

    elseif(empty($email))
    {
        $message = "Email is required!";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Invalid email format!";
    }

    elseif(empty($password))
    {
        $message = "Password is required!";
    }

    elseif(strlen($password) < 6)
    {
        $message = "Password must be at least 6 characters!";
    }

    elseif(empty($phone))
    {
        $message = "Phone number is required!";
    }

    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $message = "Phone number must contain exactly 10 digits!";
    }

    elseif(empty($prn))
    {
        $message = "PRN number is required!";
    }

    elseif(!preg_match("/^[A-Z0-9]{10}$/", $prn))
    {
        $message = "PRN must be 10 length uppercase characters no space!";
    }

    else
    {
        // CHECK EMAIL OR PRN ALREADY EXISTS

        $check_user = "SELECT * FROM users 
        WHERE user_email='$email' 
        OR prn_number='$prn'";

        $result = mysqli_query($conn, $check_user);

        if(mysqli_num_rows($result) > 0)
        {
            $existing_user = mysqli_fetch_assoc($result);

            if($existing_user['user_email'] == $email)
            {
                $message = "Email already exists!";
            }

            elseif($existing_user['prn_number'] == $prn)
            {
                $message = "PRN already registered!";
            }
        }

        else
        {
            $insert_query = "INSERT INTO users
            (user_name, user_email, user_password, user_phone, prn_number)

            VALUES
            ('$name', '$email', '$password', '$phone', '$prn')";

            if(mysqli_query($conn, $insert_query))
            {
                $message = "Registration Successful! Please login now.";
            }

            else
            {
                $message = "Registration Failed!";
            }
        }
    }
}
?>
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Signup</title>

    <link rel="stylesheet" href="css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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





<div class="signup-container">

   <form method="POST" class="signup-form">

       <h2>Create Account</h2>
    
       <?php if(!empty($message)) { ?>
           <p class="message">
               <?php echo $message; ?>
           </p>
       <?php } ?>
    
       

       

       <input type="text" name="name" placeholder="Enter Full Name">

       <input type="email" name="email" placeholder="Enter Email">

       <input type="password" name="password" placeholder="Enter Password">

       <input type="text" name="phone" placeholder="Enter Phone Number">

             <!-- ADDED PRN FIELD (CASE 1 REQUIREMENT) -->
       <input type="text" name="prn" placeholder="Enter PRN Number">

       <button type="submit" name="register">
           Signup
       </button>

       <p class="login-link">
           Already have an account?

           <a href="login.php">
                    Login
                </a>
       </p>

        </form>

    </div>

</body>
</html>