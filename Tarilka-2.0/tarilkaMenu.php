<?php 
    session_start();

    include 'db_connect.php';

    include 'cart_codes/cartFunctions.php';
    $cart_info = countItemsAndPrice();

    $current_user = $_SESSION['full_name'] ?? null; 

   $allowed = ['light', 'dark'];
    $theme = $_COOKIE['theme'] ?? 'light';
    if(!in_array($theme, $allowed, true)) $theme = 'light';

    $categories = $conn->query("SELECT id, name FROM menu_categories ORDER BY sort_order");

    

    // read the allowed allergen values from the SET column definition
    $allergens = [];
    $res = $conn->query("SELECT name FROM allergens ORDER BY name");
      while ($row = $res->fetch_assoc()) {
          $allergens[] = $row['name'];
      }

    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tarilka | Menu</title>
    <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="images/favicon.ico" />
  <link href="css/tarilochka.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bagel+Fat+One&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
  <link href="css/styles.css" rel="stylesheet">
  
  
</head>
<body class="<?= $theme === 'dark' ? 'dark' : ''?>">
   

  <!-- ================= HERO ================= -->
  <header class="hero hero-small">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 1%;  left: -3%; --s: 60; --r: -10deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 1%;  right: -3%; --s: 60; --r: 12deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 17%; left: 9%;  --s: 36; --r: 20deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 17%; right: 9%; --s: 36; --r: -15deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 30%; left: 1%;  --s: 56; --r: 5deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 30%; right: 0%; --s: 62; --r: -8deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 46%; left: 20%; --s: 30; --r: 30deg;">
    <img class="plate" src="images/logo.png" alt="" aria-hidden="true" onerror="this.remove()" style="top: 46%; right: 20%; --s: 30; --r: 0deg;">

    
    
    <div id="basket_modal" class="box3 div-border div-no-border form-container"></div>
    <div class="content container">
      <nav class="site-nav" aria-label="Main">
        <a href="index.php">home</a>
        <a href="book.php">reservation</a>
        <a href="userAccount.php">tarilka</a>

        <div class="nav-right">
          <span id="auth_slot">
            <?php if ($current_user): ?>
              <a type="button" class="btn-book login_btn" href="userAccount.php"><?php echo htmlspecialchars($current_user); ?></a>
            <?php else: ?>
              <button type="button" class="btn-book" onclick="showLoginModal()">LOGIN</button>
            <?php endif; ?>
          </span>

          <div id="cart_response">
            <a href="#" onclick='showShoppingBasket()' id="cartImg"><img src="img/cart.png" alt="Cart"></a>
            <span>
              <span style="background-color: #0f3680; color: #f9d12b; padding: 2px 6px; border-radius: 4px;">
                <?php echo $cart_info['no_of_items']; ?>
              </span>
              <br>
              €<?php echo number_format($cart_info['total_price'], 2); ?>
            </span>
          </div>
        </div>
      </nav>
      
      
      


      <h2 class="brand">MENU</h2>
      
     
    
    </div>
</header>
            
 <button onclick="topFunction()" id="backToTop" title="Go to top">↑</button>

     

  <main class="container py-4">
    <div class="row g-4">

      <!-- filters column -->
      <div class="col-lg-4">
        <form id="menu_form" onsubmit="return false;" class="d-grid gap-3 position-sticky">

          <select name="menu_categories" id="manu_categories" class="form-select" onchange="updateDishList()">
            <option value="">All categories</option>
            <?php while ($c = $categories->fetch_assoc()): ?>
               <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endwhile; ?>
          </select>

          <select name="availability" id="availability" class="form-select" onchange="updateDishList()">
            <option value="">Any availability</option>
            <option value="1">Available</option>
            <option value="0">Unavailable</option>
          </select>

          <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle w-100" type="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
              Exclude allergens
            </button>
            <ul class="dropdown-menu p-2 w-100" style="max-height: 300px; overflow-y: auto;">
              <?php foreach ($allergens as $a): ?>
                <li>
                  <label class="dropdown-item">
                    <input class="form-check-input me-2" type="checkbox" name="allergens[]"
                           value="<?= htmlspecialchars($a) ?>" onchange="updateDishList()">
                    <?= htmlspecialchars(ucfirst($a)) ?>
                  </label>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          
        </form>
        <div id="nums">
          <br><p id="results_count" class="text-muted mb-0"></p>
        </div>
      </div>

      <!-- dishes column -->
      <div class="col-lg-8">
        <div id="menu_response" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4"></div>
      </div>

    </div>
    
      
  </main>
  <!-- ================= FOOTER ================= -->
  <footer class="site-footer">
     <button id="themeToggle" type="button" onclick="darkMode()">
                      <?= $theme === 'dark' ? '𖤓˚࿔' : 'ִֶָ࣪☾.' ?>
                </button>
                  <script>
                    function darkMode() {
                      const isDark = document.body.classList.toggle("dark");
                      const theme = isDark ? 'dark' : 'light';

                      document.getElementById('themeToggle').textContent = isDark ? '𖤓˚࿔' : 'ִֶָ࣪☾.';

                      fetch('theme/set_theme.php', {
                        method: 'POST',
                        headers: {'Content-Type':'application/x-www-form-urlencoded'},
                        body: 'theme=' + encodeURIComponent(theme)
                      });
                      // let element = document.body;
                      // element.classList.toggle("dark");
                    }
                    
                  </script>
      
   
    <div class="footer-top">
      <div class="footer-cols">
        <ul>
          <li><a href="#" data-modal="customer-service">Customer Service</a></li>
          <li><a href="#" data-modal="our-farm">Our Farm</a></li>
        </ul>
        <ul>
          <li><a href="index.php" >About Us</a></li>
          <li><a href="#" data-modal="contact-us">Contact Us</a></li>
        </ul>
      </div>

      <div id="customer-service" class="modal footer_modal">
        <div class="modal-content">
          <span class="close">&times;</span>
            <h3>Customer Service</h3>
              <p>Tarilka is catering company that will plan your on-site banquet or anyhting else quickly
                and with the best quality. We take care of all the worries - from purchasing products and selecting music to cleaning
                the room after the event.
              </p>

              <h4>Reservations</h4>
              <p>You can book a table on our <a href="book.php">reservation page</a>.
                To change or cancel a booking, please contact us at least
                <strong>24 hours</strong> in advance.
              </p>
              <h5> What do we offer: </h5>
                <ul>
                  <li>Vast assortment of dishes</li>
                  <li>Professional serving</li>
                  <li>Unique ideas and decision for the decoration of tables and dishes</li>
                  <li>Large selection of locations</li>
                  <li>All the necessary accessories for the celebration</li>
                  <li>Individual integrated approach to each celebration - from children's birthday to wedding party</li>
                  <li> Full on-site buffet style</li>
                </ul>

              <h4>Allergies &amp; dietary needs</h4>
              <p>Every dish on our <a href="tarilkaMenu.php">menu</a> can be filtered by dietary
                preference. If you have a serious allergy, please let us know when you book
                and our chefs will take care of you.</p>

              <h4>Your account</h4>
              <p>Log in to see your bookings and status of upcoming ones in your
                <a href="userAccount.php">Tarilka account</a>.</p>

              <h4>Opening hours</h4> 
              <ul class="modal-list">
                <li><span>Mon – Thu</span><span>12:00 – 22:00</span></li>
                <li><span>Fri – Sat</span><span>12:00 – 23:00</span></li>
                <li><span>Sunday</span><span>12:00 – 21:00</span></li>
              </ul>

              <p class="modal-note">Still need help? Call <strong>+353 87 456 18 29</strong> or email
                <a href="mailto:tarilka.help@gmail.com">tarilka.help@gmail.com</a>.</p>
        </div>
      </div>


      <div id="our-farm" class="modal footer_modal">
        <div class="modal-content">
          <span class="close">&times;</span>
              <h3>Our Farm</h3>
          <p>Great food starts long before it reaches the plate. Most of what we cook
            comes from our own small farm in <strong>County Clare</strong>, 
            just an hour from our office.</p>

          <h4>What we grow</h4>
          <ul class="modal-bullets">
            <li>Seasonal vegetables and salad leaves</li>
            <li>Fresh herbs, picked the morning they're served</li>
            <li>Free-range eggs from our own hens</li>
            <li>Berries and apples for our desserts and preserves</li>
          </ul>

          <h4>Nutrient-rich</h4>
          <p>We prioritise meals thta fuel your body with energy and support your overall health, without
            compromising on taste.
          </p>

          <h4>Local partners</h4>
          <p>Anything we can't grow ourselves, such as meat, fish and dairy, comes from
            Irish producers we know by name.</p>

          <p class="modal-note"> From local field to your <em>tarilka</em>.</p> <!-- edit -->
        </div>
      </div>




       <div id="contact-us" class="modal  footer_modal">
        <div class="modal-content">
          <span class="close">&times;</span>
          <p><strong>Phone:</strong>+353 87 456 18 29</p>
          <p><strong>Email:</strong><a href="mailto:tarilka.help@gmail.com">tarilka.help@gmail.com</a></p>
        </div>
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
  
 
  <script src="js/tarilkaMenu.js"></script>
  <script src="js/utils.js"></script>
  <script src="js/cartFunctions.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>
