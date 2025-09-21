<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
   header('location:home.php');
   exit;
}

// ✅ Fetch user profile
$select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profile</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<!-- Header Section -->
<?php include 'components/user_header.php'; ?>

<!-- Profile Section -->
<section class="user-details">
   <div class="user">
      <img src="images/user-icon.png" alt="Profile Icon">
      <p><i class="fas fa-user"></i> <span><?= htmlspecialchars($fetch_profile['name']); ?></span></p>
      <p><i class="fas fa-phone"></i> <span><?= htmlspecialchars($fetch_profile['number']); ?></span></p>
      <p><i class="fas fa-envelope"></i> <span><?= htmlspecialchars($fetch_profile['email']); ?></span></p>
      <a href="update_profile.php" class="btn">Update Info</a>
      <p class="address">
         <i class="fas fa-map-marker-alt"></i> 
         <span>
            <?php 
               echo $fetch_profile['address'] == '' ? 'Please enter your address' : htmlspecialchars($fetch_profile['address']); 
            ?>
         </span>
      </p>
      <a href="update_address.php" class="btn">Update Address</a>
   </div>
</section>

<!-- Footer -->
<?php include 'components/footer.php'; ?>

<!-- Scripts -->
<script src="js/script.js"></script>

</body>
</html>
