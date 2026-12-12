<?php 
    session_start();

    include 'db_connect.php';

    include 'cart_codes/cartFunctions.php';
    $cart_info = countItemsAndPrice();

    $current_user = $_SESSION['full_name'] ?? null; 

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

    
    
    <div id="basket_modal" class="box3 div-border div-no-border form-container"></div>
    <div class="content container">
      <nav class="site-nav" aria-label="Main">
        <a href="index.php">home</a>
        <a href="book.php">reservation</a>

        <div class="nav-right">
          <span id="auth_slot">
            <?php if ($current_user): ?>
              <button type="button" class="btn-book login_btn" onclick="logoutUser()"><?php echo htmlspecialchars($current_user); ?></button>
            <?php else: ?>
              <button type="button" class="btn-book" onclick="showLoginModal()">LOGIN</button>
            <?php endif; ?>
          </span>

          <div id="cart_response">
            <a href="#" onclick='showShoppingBasket()'><img src="img/cart.png" alt="Cart"></a>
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
      
      


      <h1 class="brand">MENU</h1>
      
      
    
    </div>
</header>
            
 

     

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
  
 
  <script src="js/tarilkaMenu.js"></script>
  <script src="js/utils.js"></script>
  <script src="js/cartFunctions.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>