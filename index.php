<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <link rel="stylesheet" href="master.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>path of talent</title>
</head>

<body>
  <?php
  if 
  (isset($_POST["hire_me"]) ){
    header("Location:hire_me.php");
  }elseif(isset($_POST["lets_talk"])){
        header("Location:lets_talk.php");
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

  <section class="hero">
    <div class="hero-content">
      <h1>WELCOME TO <br><span>PATH OF TALENT</span></h1>
      <pre>
we are excited to have you join us.here,we believe in your ability 
to innovate and evolve ,and yogether we strive for success and
growth.our team is ready to support your every step of the way.
            </pre>
      <div class="buttons">
        <form method="post">
        <button name="hire_me">HIRE ME</button>
        <button name="lets_talk">LET’S TALK</button>
        </form>

      </div>
    </div>
  </section>

  <!-- <footer class="footer">
    <a href="https://www.facebook.com/share/14L3F689EZk/" target="_blank">facebook</a>
    <a href="instagram" target="_blank">instagram</a>
    <a href="google" target="_blank">google</a>
    <a href="whatsapp" target="_blank">whatsapp</a>
    <a href="phone" target="_blank">phone</a>
  </footer> -->
  </div>
</body>

</html>