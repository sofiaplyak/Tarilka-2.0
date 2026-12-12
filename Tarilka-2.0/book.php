<?php 
    session_start();

    include 'db_connect.php';

    $current_user = $_SESSION['full_name'] ?? null; 

    $items = $_SESSION['booking_items'] ?? [];
$total = 0;
foreach ($items as $it) $total += $it['qty'] * $it['price'];

$services = $conn->query("SELECT id, title FROM services ORDER BY sort_order");
include 'cart_codes/cartFunctions.php';

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tarilka | Booking</title>
  
  <link href="css/tarilochka.css" rel="stylesheet">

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
        <a href="index.php">home</a>
        <a href="tarilkaMenu.php">menu</a>
        
      </nav>
      
      


      <h1 class="brand">BOOKING</h1>
     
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
  <main>
    <div class="row g-4">

      <!-- filters column -->
      <div class="col-lg-7">
        <form id="booking_form" onsubmit="return false;" class="t-panel d-grid gap-3 position-sticky">
            <h2 class="h4 mb-3">Event Details</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="full_name">Full Name</label>
                  <input class="form-control" id="full_name" name="full_name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="email">Email</label>
                  <input class="form-control" id="email" name="email" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="phone">Phone</label>
                  <input class="form-control" id="phone" name="phone" type="tel" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="event_date">Date</label>
                  <input class="form-control" id="event_date" name="event_date" type="date" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="guests">No. of Guests</label>
                  <input class="form-control" id="guests" name="guests" type="number" min="4" required>
                </div>
                <div class="col-md-12">
                  <label class="form-label" for="venue">Event Address</label>
                  <input class="form-control" id="venue" name="venue" required>
                </div>
                <div class="col-12">
                  <label class="form-label" for="service_id">Service</label>
                  <select class="form-select" id="service_id" name="service_id" required>
                    <option value="">Choose the Service</option>
                    <?php while ($s = $services->fetch_assoc()) : ?>
                      <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['title']) ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label" for="notes">Notes (allergies, setup, anything special)</label>
                  <textarea class="form-control" id="notes" name="notes" rows="3">Type smth in here...</textarea>
                </div>
              </div>
              <div id="bookingMessage" class="alert mt-3" role="alert"></div>
              <button type="submit" class="btn" mt-3>Book</button>
        </form>
       </div>

       <div class="col-lg-5">
        <div class="t-panel">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h4 mb-0">Chosen Dishes</h2>
            <a href="tarilkaMenu.php" class="link-dark">If you want more?</a>
          </div>
         
            <div id="booking_cart_summary">
            <?php
            if (!empty($_SESSION['cart'])) {

              echo '<table id="cart_table" class="cart-table">';
              echo '<thead>
                        <tr>
                            <th>Image</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Price (Each)</th>
                            <th>Total</th>
                        </tr>
                      </thead>';
              echo '<tbody>';

              $grandTotal = 0;

              foreach ($_SESSION['cart'] as $item) {
                $name = htmlspecialchars($item['name']);
                $quantity = htmlspecialchars($item['quantity']);
                $price = number_format((float) $item['price'], 2);
                $total = number_format((float) $item['price'] * $item['quantity'], 2);

                $grandTotal += (float) $item['price'] * $item['quantity'];

                $image = !empty($item['image']) ? htmlspecialchars($item['image']) : 'img/logo.png';

                echo "<tr>
                            <td><img src='$image' alt='$name' style='width:60px; height:auto;'></td>
                            <td>$name</td>
                            <td>$quantity</td>
                            <td>€$price</td>
                            <td>€$total</td></tr>";
              }

              $grandTotalFormatted = number_format($grandTotal, 2);
              echo "<tr>
                        <td colspan='4' style='text-align:right; font-weight:bold;'>Estimated Total:</td>
                        <td style='font-weight:bold;'>€$grandTotalFormatted</td>
                      </tr>";

              echo '</tbody>';
              echo '</table>';
              echo '<p><a href="tarilkaMenu.php">Change my menu choices</a></p>';

            } else {
              echo '<p>You have not chosen any dishes yet. <a href="menu.php">Browse the menu</a> or continue to book without a menu.</p>';
            }
            ?>
            </div>

        <p class="small mt-2 mb-0">The final price is confirmed by our team after we review your request.</p>
        </div>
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
  
  <script src="bookings_utils/js/book.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/functions.js"></script>
</body>
</html>