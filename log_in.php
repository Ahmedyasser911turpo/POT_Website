<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="master.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <title>Log_in</title>
</head>

<body>
    <header>
        <!-- <img src="icon.jpg" alt="pot"> -->
        <nav class="navbar">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="log_in.php">LOG_IN </a>
            <a href="community.php">COMMUNITY</a>
            <a href="https://pot-on-top.netlify.app/">s1 HARDWARE</a>
            <a href="https://pot-on-top.netlify.app/">s1 SOFTWARE</a>
        </nav>
    </header>

<?php
    include "dbconnection.php";

if (isset($_POST["sub"])) {
    $email = $_POST["email"];
    $password = $_POST["pass"];

    if (empty($email)) {
        $errorM = "⚠️ Email is required";
        header("Location:log_in.php?error=$errorM");
        exit;
    } elseif (empty($password)) {
        $errorM = "⚠️ Password is required";
        header("Location:log_in.php?error=$errorM");
        exit;
    } else {
        $sql = mysqli_query($conn, "SELECT * FROM users_data WHERE email='$email' AND password='$password'");
        
        if (mysqli_num_rows($sql) == 1) {
            $row = mysqli_fetch_assoc($sql);
            $role = $row['role'];

            if ($role === "member") {
                header("Location:member.php"); 
                exit;
            } elseif($role === "admin") {
                header("Location:admin.php");
                exit;
            }else {
            $errorM = "⚠️ Email or password is incorrect";
            header("Location:log_in.php?error=$errorM");
            exit;
        }

      } else {
            $errorM = "⚠️ Email or password is incorrect";
            header("Location:log_in.php?error=$errorM");
            exit;
        }
    }
}
?>


    <form class="login-form" method="post">
        <h2>Log in</h2>
            <!-- error masage -->
            <?php if (isset($_GET['error'])) { ?>
            <b style="color: #f00;"><?=$_GET['error']?></b><br>
            <?php } ?>
        <!--====================================================-->
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" autofocus placeholder="Your Email">
        <br>
        <label for="password">Password:</label>
        <input id="password" type="password" name="pass" placeholder="Password" maxlength="20">
        <br>
        <input id="login" type="submit" value="Log in" name="sub">
    </form>

    <!-- <footer class="footer">
        <a href="https://www.facebook.com/share/14L3F689EZk/" target="_blank">facebook</a>
        <a href="instagram" target="_blank">instagram</a>
        <a href="google" target="_blank">google</a>
        <a href="whatsapp" target="_blank">whatsapp</a>
        <a href="phone" target="_blank">phone</a>
    </footer> -->
</body>

</html>