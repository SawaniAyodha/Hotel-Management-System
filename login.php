<?php

include 'components/connect.php';

session_start();

if(isset($_POST['login'])){  // Changed 'submit' to 'login' to match the form button name

   $email = $_POST['email'];
   $pass = md5($_POST['password']);

   // Prepare the SQL statement
   $select = $conn->prepare("SELECT * FROM user_form WHERE email = :email AND password = :password");
   $select->bindParam(':email', $email);
   $select->bindParam(':password', $pass);
   $select->execute();

   if($select->rowCount() > 0){

      $row = $select->fetch(PDO::FETCH_ASSOC);

      if($row['user_type'] == 'admin'){
         $_SESSION['admin_name'] = $row['name'];
         header('location:dashboard.php');
      } elseif($row['user_type'] == 'user'){
         $_SESSION['user_name'] = $row['name'];
         header('location:index.php');
      }

   } else {
      $error[] = 'Incorrect email or password!';
   }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login Form</title>
    <style>
        :root {
            --main-color: #c5d7cc;
            --sub-color: #000000;
            --white: #ffffff;
            --border: .8rem solid rgba(143, 220, 183, 0.3);
        }

        * {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
            border: none;
            text-decoration: none;
        }

        *::selection {
            background-color: var(--sub-color);
            color: var(--main-color);
        }

        html {
            font-size: 60%;
            overflow-x: hidden;
            scroll-behavior: smooth;
            scroll-padding-top: 2rem;
        }

        body {
            background-color: #e2f6e5;
            font-size: 1.6rem;
        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        section {
            padding: 3rem 2rem;
            max-width: 50rem;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h3 {
            text-align: center;
            font-size: 3rem;
            color: var(--sub-color);
            margin-bottom: 2rem;
        }

        .form-container {
            width: 100%;
        }

        .input-field {
            margin-bottom: 1.5rem;
        }

        label {
            font-size: 1.6rem;
            color: var(--sub-color);
            display: block;
            margin-bottom: .5rem;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 1rem;
            border: 1px solid var(--sub-color);
            border-radius: .5rem;
            font-size: 1.6rem;
        }

        .btn {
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

        .btn:hover {
            border-radius: .3rem;
            background-color: var(--sub-color);
            color: var(--main-color);
        }

        p {
            text-align: center;
            margin-top: 1rem;
            font-size: 1.4rem;
        }

        p a {
            color: var(--sub-color);
            text-decoration: underline;
        }

        .error-msg {
            display: block;
            background-color: red;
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
                <h3>Login now</h3>

                <?php 
                if (isset($error)) {
                    foreach ($error as $error) {
                        echo "<p class='error-msg'>$error</p>";
                    }
                }
                ?>

                <div class="input-field">
                    <label>User email <sup>*</sup></label>
                    <input type="email" name="email" maxlength="50" required placeholder="Enter your email" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <div class="input-field">
                    <label>User password <sup>*</sup></label>
                    <input type="password" name="password" maxlength="20" required placeholder="Enter your password" oninput="this.value=this.value.replace(/\s/g,'')">
                </div>

                <button type="submit" name="login" class="btn">Login now</button>
                <p>Don't have an account? <a href="register.php">Register now</a></p>
            </form>
        </div>
    </section>
</div>



















<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include 'components/message.php'; ?>

</body>
</html>