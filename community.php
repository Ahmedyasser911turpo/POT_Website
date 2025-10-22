<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="stylesheet" href="master.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <title>community</title>
</head>

<body>
    <?php
    include "dbconnection.php";
    if (isset($_POST["submit"])) {
        $text = $_POST["text"];
        if (empty($text)){
            $errorM = "⚠️ Please fill out this field";
            header("Location:community.php?masage=$errorM");
        }
        else {
            $sql = mysqli_query($conn ,"INSERT INTO posts (post) VALUES ('$text')");
            $sucsessM = "post published sucsessfuly";
            header("Location:community.php?masage=$sucsessM");
        }
        
    }
    ?>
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


    <main>
       

        <form class="post-form" method="post">
             <h2>NEW POST</h2>
             <?php if (isset($_GET["masage"])) { ?>
                <b style="color: #f00;"><?=$_GET['masage']?></b><br>
                <?php } ?>
            <textarea name="text" cols="40" rows="10" placeholder="Write your post here..."></textarea>
            <br />
            <input id="share" type="submit" value="SHARE" name="submit" />
        </form>
    </main>
    <!-- <footer class="footer">
            <a href="https://www.facebook.com/share/14L3F689EZk/" target="_blank">facebook</a>
            <a href="instagram" target="_blank">instagram</a>
            <a href="google" target="_blank">google</a>
            <a href="whatsapp" target="_blank">whatsapp</a>
            <a href="phone" target="_blank">phone</a> -->
</body>

</html>