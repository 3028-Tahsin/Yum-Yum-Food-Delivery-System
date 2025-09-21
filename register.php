<?php
include 'components/connect.php';
session_start();

// Enable error reporting (for development only)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// If already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
   header('location:home.php');
   exit;
}

// Handle registration
if (isset($_POST['submit'])) {

   // Sanitize and receive inputs
   $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_SPECIAL_CHARS);
   $address = filter_var($_POST['address'], FILTER_SANITIZE_SPECIAL_CHARS);
   $password = $_POST['password'];
   $cpass = $_POST['cpass'];

   // Check if email or number already exists
   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR number = ?");
   $select_user->execute([$email, $number]);

   if ($select_user->rowCount() > 0) {
      $message[] = '❌ Email or number already exists!';
   } elseif ($password !== $cpass) {
      $message[] = '❌ Confirm password did not match!';
   } else {
      // Hash the password
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      // Insert user
      $insert_user = $conn->prepare("INSERT INTO `users` (name, email, number, password, address) VALUES (?, ?, ?, ?, ?)");
      $insert_user->execute([$name, $email, $number, $hashed_password, $address]);

      // Auto-login
      $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
      $select_user->execute([$email]);
      $row = $select_user->fetch(PDO::FETCH_ASSOC);

      if ($row && password_verify($password, $row['password'])) {
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
         exit;
      }
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <!-- Show Error/Success Messages -->
   <?php
   if (isset($message)) {
      foreach ($message as $msg) {
         echo '<div class="message"><span>' . $msg . '</span><i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
      }
   }
   ?>

   <form action="" method="post">
      <h3>Register Now</h3>
      <input type="text" name="name" required placeholder="Enter your name" class="box" maxlength="50">
      <input type="email" name="email" required placeholder="Enter your email" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="tel" name="number" required placeholder="Enter your number" class="box" pattern="[0-9]{10}" maxlength="10" title="Enter 10-digit phone number">
      <input type="text" name="address" required placeholder="Enter your address" class="box" maxlength="500">
      <input type="password" name="password" required placeholder="Enter your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="password" name="cpass" required placeholder="Confirm your password" class="box" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
      <input type="submit" value="Register Now" name="submit" class="btn">
      <p>Already have an account? <a href="login.php">Login now</a></p>
   </form>
</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
