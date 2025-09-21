<?php

include 'components/connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   header('location:home.php');
   exit;
}

// Fetch existing user info to use in form
$select_user = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_user->execute([$user_id]);
$fetch_profile = $select_user->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);

   // Update name
   if (!empty($name)) {
      $update_name = $conn->prepare("UPDATE `users` SET name = ? WHERE id = ?");
      $update_name->execute([$name, $user_id]);
   }

   // Update email
   if (!empty($email) && $email != $fetch_profile['email']) {
      $check_email = $conn->prepare("SELECT id FROM `users` WHERE email = ? AND id != ?");
      $check_email->execute([$email, $user_id]);
      if ($check_email->rowCount() > 0) {
         $message[] = 'Email already taken!';
      } else {
         $update_email = $conn->prepare("UPDATE `users` SET email = ? WHERE id = ?");
         $update_email->execute([$email, $user_id]);
      }
   }

   // Update number
   if (!empty($number) && $number != $fetch_profile['number']) {
      $check_number = $conn->prepare("SELECT id FROM `users` WHERE number = ? AND id != ?");
      $check_number->execute([$number, $user_id]);
      if ($check_number->rowCount() > 0) {
         $message[] = 'Number already taken!';
      } else {
         $update_number = $conn->prepare("UPDATE `users` SET number = ? WHERE id = ?");
         $update_number->execute([$number, $user_id]);
      }
   }

   // Password update
   if (!empty($_POST['old_pass']) || !empty($_POST['new_pass']) || !empty($_POST['confirm_pass'])) {
      $old_pass = $_POST['old_pass'];
      $new_pass = $_POST['new_pass'];
      $confirm_pass = $_POST['confirm_pass'];

      if (!password_verify($old_pass, $fetch_profile['password'])) {
         $message[] = 'Old password not matched!';
      } elseif ($new_pass !== $confirm_pass) {
         $message[] = 'Confirm password not matched!';
      } else {
         $new_hashed = password_hash($confirm_pass, PASSWORD_DEFAULT);
         $update_pass = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
         $update_pass->execute([$new_hashed, $user_id]);
         $message[] = 'Password updated successfully!';
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="form-container update-form">
   <form action="" method="post">
      <h3>Update Profile</h3>
      <input type="text" name="name" placeholder="<?= $fetch_profile['name']; ?>" class="box" maxlength="50">
      <input type="email" name="email" placeholder="<?= $fetch_profile['email']; ?>" class="box" maxlength="50">
      <input type="number" name="number" placeholder="<?= $fetch_profile['number']; ?>" class="box" maxlength="10" oninput="this.value = this.value.slice(0, 10)">
      
      <input type="password" name="old_pass" placeholder="Enter old password" class="box" maxlength="50">
      <input type="password" name="new_pass" placeholder="Enter new password" class="box" maxlength="50">
      <input type="password" name="confirm_pass" placeholder="Confirm new password" class="box" maxlength="50">
      
      <input type="submit" value="Update Now" name="submit" class="btn">
   </form>
</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>
