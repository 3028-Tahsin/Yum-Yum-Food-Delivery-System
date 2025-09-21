<?php

include 'components/connect.php';
session_start();

if(isset($_SESSION['user_id'])){
   header('location:home.php');
   exit;
}

if(isset($_POST['submit'])){

   // Email and password input
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
   $password = $_POST['password'];

   // User fetch by email only
   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
   $select_user->execute([$email]);

   if($select_user->rowCount() > 0){
      $row = $select_user->fetch(PDO::FETCH_ASSOC);
      // Verify password with hashed password stored in DB
      if(password_verify($password, $row['password'])){
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
         exit;
      } else {
         $message[] = 'Incorrect password!';
      }
   } else {
      $message[] = 'No user found with this email!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Login</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
   <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Login Now</h3>

      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message">'.$msg.'</div>';
         }
      }
      ?>

      <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')" />
      <input type="password" name="password" required placeholder="Enter your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')" />
      <input type="submit" value="Login Now" name="submit" class="btn" />
      <p>Don't have an account? <a href="register.php">Register now</a></p>
   </form>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
