<?php 
    session_start();
    $current_user = $_SESSION['full_name'] ?? null; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tarilka</title>
  <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="images/favicon.ico" />
  

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">

  <link href="css/styles.css" rel="stylesheet">
  
</head>
<body>
   

  <!-- ================= HERO ================= -->
  <header class="hero">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 1%;  left: -3%; --s: 60; --r: -10deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 1%;  right: -3%; --s: 60; --r: 12deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 17%; left: 9%;  --s: 36; --r: 20deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 17%; right: 9%; --s: 36; --r: -15deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 30%; left: 1%;  --s: 56; --r: 5deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 30%; right: 0%; --s: 62; --r: -8deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 46%; left: 20%; --s: 30; --r: 30deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 46%; right: 20%; --s: 30; --r: 0deg;">

    

    <div class="content container">
      <nav class="site-nav" aria-label="Main">
        <a href="tarilkaMenu.php">menu</a>
        <a href="book.php">reservation</a>
        <a href="#about">about</a>
      </nav>
      
      


      <h1 class="brand">TARILKA</h1>
      <p class="tagline">It's time to plan your on-site celebration without any worries</p>
      <span id="auth_slot">
          <?php if ($current_user): ?>
            <div><h3>hi, <?php echo htmlspecialchars($current_user); ?></h3></div><br>
            <button type="btn-book" class="auth-link btn-book" onclick="logoutUser()">LOG OUT</button>
          <?php else: ?>
            <button type="btn-book" class="auth-link btn-book" onclick="showLoginModal()">LOGIN</button>
          <?php endif; ?>
        </span>
    
          
     
    </div>
  </header>
            <!-- <div id="changing_theme">
              <button id="appearance-btn" type="button" aria-label="Change appearance" aria-expanded="false" onclick="changeTheme()">🎨</button>
              <?php include 'theme_form.php'?>
            </div>
   -->
  <main>

    <!-- ================= ABOUT ================= -->
    <section id="about" class="container column py-4">
      <div class="about-card">
        <div class="row align-items-center g-3">
          <div class="col-7">
            <h2>About us</h2>
            <p>With a deep love for fresh, seasonal ingredients, we specialise in creating customised menus that cater to all tastes and dietary preferences</p>
          </div>
          <div class="col-5">
            <div class="chef-circle">
              <img src="images/chef.gif" alt="Our satisfied customer in front of their order " onerror="this.remove()">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= BURGER / WHY US ================= -->
    <section class="container column pb-5" aria-label="What we offer">
      <div class="layer">
        <img src="images/burger_top.png" alt="Burger bun with bacon">
        <p class="caption left mb-0">From online ordering to quick pick-up options, we make it easy and fast to get your healthy meal when you need it</p>
      </div>

      <div class="layer">
        <img src="images/burger_middle.png" alt="Tomato, lettuce and a beef patty">
        <p class="caption right mb-0">We use only the finest, fresh ingredients to ensure that every meal is packed with nutrients and flavor</p>
      </div>

      <div class="layer">
        <img src="images/burger_bottom.png" alt="Cheese and the bottom bun">
        <p class="caption left mb-0">We offer a variety of meals that cater to different dietary preferences and restrictions. No matter your needs, we've got you covered!</p>
      </div>
    </section>

  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="site-footer">
    <div class="footer-top">
      <div class="footer-cols">
        <ul>
          <li><a href="#">Customer Service</a></li>
          <li><a href="#">Our Farm</a></li>
        </ul>
        <ul>
          <li><a href="#about">About Us</a></li>
          <li><a href="#">Contact Us</a></li>
        </ul>
      </div>

      <div class="social">
        <a href="#" aria-label="X"><i class="bi bi-twitter-x"></i></a>
        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>

    <div class="wordmark" aria-label="Tarilka">
      <span class="t" aria-hidden="true">T</span>
      <span class="rest" aria-hidden="true">arilka</span>
    </div>
  </footer>

  <div id="backdrop" onclick="closeModal()"></div>
  <div id="login_modal"></div>
  
  <script src="js/utils.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js\functions.js"></script>
</body>
</html>