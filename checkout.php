



<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   header('location:home.php');
   exit;
}

$message = []; // message array ensure

if(isset($_POST['submit'])){

   try {
      $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
      $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
      $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
      $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);
      $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
      $total_products = $_POST['total_products'];
      $total_price = $_POST['total_price'];

      // cart check
      $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
      $check_cart->execute([$user_id]);

      if($check_cart->rowCount() > 0){
         if($address == ''){
            $message[] = '❌ Please add your address before placing order!';
         }else{
            // Insert new order
            $insert_order = $conn->prepare("INSERT INTO `orders`
            (user_id, name, number, email, method, address, total_products, total_price, payment_status, placed_on) 
            VALUES(?,?,?,?,?,?,?,?,?,NOW())");

            $insert_order->execute([
               $user_id, 
               $name, 
               $number, 
               $email, 
               $method, 
               $address, 
               $total_products, 
               $total_price,
               'pending'
            ]);

            // Delete cart
            $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
            $delete_cart->execute([$user_id]);

            $message[] = '✅ Order placed successfully!';
         }
      }else{
         $message[] = '⚠️ Your cart is empty!';
      }

   } catch (PDOException $e) {
      $message[] = "❌ Database Error: " . $e->getMessage();
   }
}

// fetch user profile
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
   <title>checkout</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- message show -->
<?php if(!empty($message)){ ?>
   <div class="message-container">
      <?php foreach($message as $msg){ ?>
         <p class="message"><?= $msg; ?></p>
      <?php } ?>
   </div>
<?php } ?>

<div class="heading">
   <h3>checkout</h3>
   <p><a href="home.php">home</a> <span> / checkout</span></p>
</div>

<section class="checkout">

   <h1 class="title">order summary</h1>

<form action="" method="post">

   <div class="cart-items">
      <h3>cart items</h3>
      <?php
         $grand_total = 0;
         $cart_items = [];
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         if($select_cart->rowCount() > 0){
            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
               $cart_items[] = $fetch_cart['name'].' ('.$fetch_cart['price'].' x '.$fetch_cart['quantity'].')';
               $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
      ?>
      <p><span class="name"><?= htmlspecialchars($fetch_cart['name']); ?></span>
         <span class="price">$<?= htmlspecialchars($fetch_cart['price']); ?> x <?= htmlspecialchars($fetch_cart['quantity']); ?></span></p>
      <?php
            }
         }else{
            echo '<p class="empty">your cart is empty!</p>';
         }
         $total_products = implode(' - ', $cart_items);
      ?>
      <p class="grand-total"><span class="name">grand total :</span>
      <span class="price">$<?= $grand_total; ?></span></p>
      <a href="cart.php" class="btn">view cart</a>
   </div>

   <input type="hidden" name="total_products" value="<?= htmlspecialchars($total_products); ?>">
   <input type="hidden" name="total_price" value="<?= $grand_total; ?>">
   <input type="hidden" name="name" value="<?= htmlspecialchars($fetch_profile['name']); ?>">
   <input type="hidden" name="number" value="<?= htmlspecialchars($fetch_profile['number']); ?>">
   <input type="hidden" name="email" value="<?= htmlspecialchars($fetch_profile['email']); ?>">
   <input type="hidden" name="address" value="<?= htmlspecialchars($fetch_profile['address']); ?>">

   <div class="user-info">
      <h3>your info</h3>
      <p><i class="fas fa-user"></i><span><?= htmlspecialchars($fetch_profile['name']); ?></span></p>
      <p><i class="fas fa-phone"></i><span><?= htmlspecialchars($fetch_profile['number']); ?></span></p>
      <p><i class="fas fa-envelope"></i><span><?= htmlspecialchars($fetch_profile['email']); ?></span></p>
      <a href="update_profile.php" class="btn">update info</a>
      <h3>delivery address</h3>
      <p><i class="fas fa-map-marker-alt"></i>
         <span><?php if($fetch_profile['address'] == ''){echo 'please enter your address';}else{echo htmlspecialchars($fetch_profile['address']);} ?></span></p>
      <a href="update_address.php" class="btn">update address</a>
      <select name="method" class="box" required>
         <option value="" disabled selected>select payment method --</option>
         <option value="cash on delivery">cash on delivery</option>
         <option value="credit card">credit card</option>
         <option value="paytm">paytm</option>
         <option value="paypal">paypal</option>
      </select>
      <input type="submit" value="place order" 
         class="btn <?php if($fetch_profile['address'] == ''){echo 'disabled';} ?>" 
         style="width:100%; background:var(--red); color:var(--white);" 
         name="submit">
   </div>

</form>
   
</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>

