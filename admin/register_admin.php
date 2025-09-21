<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'] ?? '';

if (!$admin_id) {
    header('location:admin_login.php');
    exit;
}

if (isset($_POST['submit'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    if ($pass !== $cpass) {
        $message[] = 'Confirm password does not match!';
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // smallest missing ID ber kora
        $get_id = $conn->query("
            SELECT COALESCE(MIN(t1.id)+1, 1) AS next_id
            FROM admin t1
            WHERE NOT EXISTS (SELECT 1 FROM admin t2 WHERE t2.id = t1.id+1)
        ");
        $next_id = $get_id->fetch(PDO::FETCH_ASSOC)['next_id'];

        try {
            // insert with custom ID
            $insert_admin = $conn->prepare("INSERT INTO `admin` (id, name, password) VALUES (?, ?, ?)");
            $insert_admin->execute([$next_id, $name, $hashed_pass]);
            $message[] = "✅ New admin registered successfully with ID = $next_id!";
        } catch (PDOException $e) {
            $message[] = '❌ Error: ' . $e->getMessage();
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
    <title>Register Admin</title>

    <!-- font awesome cdn link  -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
    />

    <!-- custom css file link  -->
    <link rel="stylesheet" href="../css/admin_style.css" />
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<!-- register admin section starts  -->

<section class="form-container">

    <?php
    if (isset($message)) {
        foreach ($message as $msg) {
            echo '
            <div class="message">
                <span>' . htmlspecialchars($msg) . '</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>
            ';
        }
    }
    ?>

    <form action="" method="POST">
        <h3>Register New Admin</h3>
        <input
            type="text"
            name="name"
            maxlength="20"
            required
            placeholder="Enter your username"
            class="box"
            oninput="this.value = this.value.replace(/\s/g, '')"
        />
        <input
            type="password"
            name="pass"
            maxlength="20"
            required
            placeholder="Enter your password"
            class="box"
            oninput="this.value = this.value.replace(/\s/g, '')"
        />
        <input
            type="password"
            name="cpass"
            maxlength="20"
            required
            placeholder="Confirm your password"
            class="box"
            oninput="this.value = this.value.replace(/\s/g, '')"
        />
        <input type="submit" value="Register Now" name="submit" class="btn" />
    </form>
</section>

<!-- register admin section ends -->

<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>


<!-- custom js file link  -->
<script src="../js/admin_script.js"></script>

</body>
</html>