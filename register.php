<?php
include 'components/connect.php';

if(isset($_POST['register'])){

   $name = $_POST['name'];
   $email = $_POST['email'];
   $password = sha1($_POST['password']);
   $user_type = $_POST['user_type']; // Capture the user type from the form

   // Sanitize inputs
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = filter_var($email, FILTER_SANITIZE_EMAIL);
   $password = filter_var($password, FILTER_SANITIZE_STRING);
   $user_type = filter_var($user_type, FILTER_SANITIZE_STRING);

   // Prepare SQL to insert the new user, including user_type
   $insert_user = $conn->prepare("INSERT INTO `user_form` (name, email, password, user_type) VALUES (?, ?, ?, ?)");
   $insert_user->execute([$name, $email, $password, $user_type]);

   if($insert_user){
      echo "User registered successfully!";
      header('location:login.php');
   }else{
      echo "Error in registration!";

   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/admin_style.css">

    <title>Register Form</title>
    <style>
        :root{
            --main-color:#c5d7cc;
            --sub-color:#000000;
            --white:#ffffff;
            --border:.8rem solid rgba(143, 220, 183, 0.3);
        }

        *{
            font-family: 'Montserrat', sans-serif;
            margin: 0; padding: 0;
            box-sizing: border-box;
            outline: none; border: none;
            text-decoration: none;
        }

        *::selection{
            background-color: var(--sub-color);
            color: var(--main-color);
        }

        html{
            font-size: 60%;
            overflow-x: hidden;
            scroll-behavior: smooth;
            scroll-padding-top: 2rem;
        }

        body{
            background-color:#e2f6e5;
            font-size: 1.6rem;
        }

        .main{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        section{
            padding: 3rem 2rem;
            max-width: 50rem;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h3{
            text-align: center;
            font-size: 3rem;
            color: var(--sub-color);
            margin-bottom: 2rem;
        }

        .form-container{
            width: 100%;
        }

        .input-faild,
        .input-box{
            margin-bottom: 1.5rem;
        }

        label{
            font-size: 1.6rem;
            color: var(--sub-color);
            display: block;
            margin-bottom: .5rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select{
            width: 100%;
            padding: 1rem;
            border: 1px solid var(--sub-color);
            border-radius: .5rem;
            font-size: 1.6rem;
        }

        .btn{
            display: inline-block;
            width: 100%;
            cursor: pointer;
            padding: 1rem 0;
            border: var(--border);
            font-size: 2rem;
            color: var(--sub-color);
            text-align: center;
            text-transform: capitalize;
            transition: .2s linear;
            background-color: var(--main-color);
        }

        .btn:hover{
            border-radius: .3rem;
            background-color: var(--sub-color);
            color: var(--main-color);
        }

        p{
            text-align: center;
            margin-top: 1rem;
            font-size: 1.4rem;
        }

        p a{
            color: var(--sub-color);
            text-decoration: underline;
        }

        .error-msg{
            display: block;
            background: red;
            color: white;
            text-align: center;
            padding: 0.5rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="main">
    <section>
        <div class="form-container" id="admin_login">
            <form action="" method="post" enctype="multipart/form-data">
                <h3>Register now</h3>

                <?php
                if(isset($error)){
                    foreach($error as $error){
                        echo '<span class="error-msg">'.$error.'</span>';
                    };
                };
                ?>

                <div class="input-faild">
                    <label>Username <sup>*</sup></label>
                    <input type="text" name="name" maxlength="20" required placeholder="Enter your username" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <div class="input-faild">
                    <label>User Email <sup>*</sup></label>
                    <input type="email" name="email" maxlength="50" required placeholder="Enter your email" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <div class="input-faild">
                    <label>Password <sup>*</sup></label>
                    <input type="password" name="password" maxlength="20" required placeholder="Enter your password" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <div class="input-faild">
                    <label>Confirm Password <sup>*</sup></label>
                    <input type="password" name="cpassword" maxlength="20" required placeholder="Confirm your password" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <div class="input-box">
                    <label>Select User Type<sup>*</sup></label>
                    <select name="user_type">
                        <option value="user">User</option>
                       
                    </select>
                </div>

                <button type="submit" name="register" class="btn">Register now</button>
                <p>Already have an account? <a href="login.php">Login now</a></p>
            </form>
        </div>
    </section>
</div>

  <!-- sweetalert cdn link -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<!--custom js link-->
<script type="text/javascript" src="script.js"></script>

<!--alert-->

    
</body>
</html>