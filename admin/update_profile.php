<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if (!$admin_id) {
    header('location:admin_login.php');
    exit;
}

// Fetch current admin profile info
$select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
$select_profile->execute([$admin_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

$message = [];

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $name = filter_var($name, FILTER_SANITIZE_STRING);

    if (!empty($name) && $name !== $fetch_profile['name']) {
        // Check if username already taken (except by current user)
        $select_name = $conn->prepare("SELECT * FROM `admin` WHERE name = ? AND id != ?");
        $select_name->execute([$name, $admin_id]);
        if ($select_name->rowCount() > 0) {
            $message[] = 'Username already taken!';
        } else {
            $update_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE id = ?");
            $update_name->execute([$name, $admin_id]);
            $message[] = 'Username updated successfully!';
            // Update session username if you use it
        }
    }

    $old_pass = trim($_POST['old_pass']);
    $new_pass = trim($_POST['new_pass']);
    $confirm_pass = trim($_POST['confirm_pass']);

    // Only proceed if old_pass is entered (user wants to change password)
    if (!empty($old_pass)) {

        $old_pass_hash = sha1($old_pass);

        if ($old_pass_hash !== $fetch_profile['password']) {
            $message[] = 'Old password does not match!';
        } elseif ($new_pass !== $confirm_pass) {
            $message[] = 'New password and confirm password do not match!';
        } elseif (empty($new_pass)) {
            $message[] = 'Please enter a new password!';
        } else {
            $new_pass_hash = sha1($new_pass);
            $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
            $update_pass->execute([$new_pass_hash, $admin_id]);
            $message[] = 'Password updated successfully!';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Profile Update</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/admin_style.css" />
</head>
<body>

<?php include '../components/admin_header.php' ?>

<!-- show messages -->
<?php
if (!empty($message)) {
    foreach ($message as $msg) {
        echo '<div class="message"><span>' . htmlspecialchars($msg) . '</span><i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
    }
}
?>

<section class="form-container">

   <form action="" method="POST">
      <h3>Update Profile</h3>
      <input
         type="text"
         name="name"
         maxlength="20"
         class="box"
         oninput="this.value = this.value.replace(/\s/g, '')"
         placeholder="<?= htmlspecialchars($fetch_profile['name']); ?>"
         value="<?= htmlspecialchars($fetch_profile['name']); ?>"
         required
      />
      <input
         type="password"
         name="old_pass"
         maxlength="20"
         placeholder="Enter your old password"
         class="box"
         oninput="this.value = this.value.replace(/\s/g, '')"
      />
      <input
         type="password"
         name="new_pass"
         maxlength="20"
         placeholder="Enter your new password"
         class="box"
         oninput="this.value = this.value.replace(/\s/g, '')"
      />
      <input
         type="password"
         name="confirm_pass"
         maxlength="20"
         placeholder="Confirm your new password"
         class="box"
         oninput="this.value = this.value.replace(/\s/g, '')"
      />
      <input type="submit" value="Update Now" name="submit" class="btn" />
   </form>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
