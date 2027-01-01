<?php 
   session_start();

include 'db_connect.php';
include 'cart_codes/cartFunctions.php';

$current_user = $_SESSION['full_name'] ?? null;

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
if (!isset($_SESSION['id'])) {
  $_SESSION['id'] = 0;
}

// Saved form values (same idea as $_SESSION['formFields'] in the sock checkout)
$booking = $_SESSION['bookingFields'] ?? [];

$services = $conn->query("SELECT id, title FROM services ORDER BY sort_order");


$allowed = ['light', 'dark'];
$theme = $_COOKIE['theme'] ?? 'light';
if(!in_array($theme, $allowed, true)) $theme = 'light';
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
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bagel+Fat+One&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
  <link href="css/styles.css" rel="stylesheet">
  
</head>
<body class="<?= $theme === 'dark' ? 'dark' : ''?>">
   

  <!-- ================= HERO ================= -->
  <header class="hero ">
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
        <a href="userAccount.php">tarilka</a>
      </nav>
      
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
        <form id="booking_form" onsubmit="return false;" class="t-panel d-grid gap-3 position-sticky" novalidate>
            <h2 class="h4 mb-3">Event Details</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="full_name">Full Name</label>
                  <input class="form-control" id="full_name" name="full_name" onchange="updateBookingSessionValue('full_name')"
                                                                              value="<?php echo htmlspecialchars($booking['full_name'] ?? ($current_user ?? '')); ?>" required>
                  <span id="booking-full_name-error" class="error field-error"></span>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="email">Email</label>
                  <input class="form-control" id="email" name="email" type="text" 
                        onchange="updateBookingSessionValue('email')"
                        value="<?php echo htmlspecialchars($booking['email'] ?? ''); ?>" required>
                  <span id="booking-email-error" class="error field-error"></span>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="phone">Phone</label>
                  <input class="form-control" id="phone" name="phone" type="tel"
                        onchange="updateBookingSessionValue('phone')"
                        value="<?php echo htmlspecialchars($booking['phone'] ?? ''); ?>" required>
                  <span id="booking-phone-error" class="error field-error"></span>
                </div>
                <div class="col-md-3">
                  <label class="form-label" for="event_date">Date</label>
                  <input class="form-control" id="event_date" name="event_date" type="date"
                          min="<?php echo date('Y-m-d'); ?>"
                          onchange="updateBookingSessionValue('event_date')"
                          value="<?php echo htmlspecialchars($booking['event_date'] ?? ''); ?>" required>
                  <span id="booking-event_date-error" class="error field-error"></span>
                </div>

                <div class="col-md-3">
                  <label class="form-label" for="guests">No. of Guests</label>
                  <input class="form-control" id="guests" name="guests" type="number" min="4" 
                          onchange="updateBookingSessionValue('guests')"
                          value="<?php echo htmlspecialchars($booking['guests'] ?? ''); ?>" required>
                  <span id="booking-guests-error" class="error field-error"></span>
                </div>

                <div class="col-md-12">
                  <label class="form-label" for="venue">Event Address</label>
                  <input class="form-control" id="venue" name="venue" 
                          onchange="updateBookingSessionValue('venue')"
                          value="<?php echo htmlspecialchars($booking['venue'] ?? ''); ?>" required>
                  <span id="booking-venue-error" class="error field-error"></span>
                </div>

                <div class="col-12">
                  <label class="form-label" for="service_id">Service</label>
                  <select class="form-select" id="service_id" name="service_id"
                          onchange="updateBookingSessionValue('service_id')" required>
                    <option value="">Choose the Service</option>
                    <?php while ($s = $services->fetch_assoc()) : ?>
                      <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['title']) ?></option>
                    <?php endwhile; ?>
                  </select>
                  <span id="booking-service_id-error" class="error field-error"></span>
                </div>

                <div class="col-12">
                  <label class="form-label" for="notes">Notes (allergies, setup, anything special)</label>
                  <textarea class="form-control" id="notes" name="notes" rows="3" 
                            placeholder="Type anything we should be aware..."
                            onchange="updateBookingSessionValue('notes')"><?php echo htmlspecialchars($booking['notes'] ?? ''); ?></textarea>
                  <span id="booking-notes-error" class="error field-error"></span>
                </div>
              </div>

            
             

              <fieldset id="payment" class="mt-3">
                    <legend class="h4">Payment</legend>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label" for="cname">Name</label>
                        <input class="form-control" type="text" id="cname" name="cname" autocomplete="cc-name" value="<?php echo htmlspecialchars($payment['cname'] ?? '') ?>">
                        <span id="booking-cname-error" class="error field-error" ></span>
                      </div>

                    <div class="col-md-6">
                        <label class="form-label" for="ccnum">Card Number</label>
                        <input class="form-control" type="text" id="ccnum" name="ccnum" inputmode="numeric" autocomplete="cc-number" placeholder="1111-2222-3333-4444" value="<?php echo htmlspecialchars($payment['ccnum'] ?? '') ?>">
                        <span id="booking-ccnum-error" class="error field-error" ></span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="expmonth">Exp Month</label>
                        <select class="form-select" name="expmonth" id="expmonth">
                          <option value="">MM</option>
                          <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>"><?= sprintf('%02d', $m) ?></option>
                          <?php endfor; ?>
                        </select>
                        <span id="booking-expmonth-error" class="error field-error" ></span>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="expyear">Exp Year</label>
                        <select class="form-select" id="expyear" name="expyear">
                          <option value="">YYYY</option>
                          <?php for ($y = (int) date('Y'); $y <= (int) date('Y') + 10; $y++): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                          <?php endfor; ?>
                        </select>
                        <span id="booking-expyear-error" class="error field-error"></span>
                    </div>


                    <div class="col-md-4">
                        <label class="form-label" for="cvv">CVV</label>
                        <input class="form-control" type="text" id="cvv" name="cvv" inputmode="numeric" autocomplete="cc-csc" maxlength="4" value="<?php echo htmlspecialchars($payment['cvv'] ?? '') ?>">
                        <span id="booking-cvv-error" class="error filed-error"></span>
                    </div>
                  </div>
                </fieldset>

                <div id="bookingMessage" class="alert alert-danger mt-3" role="alert" style="display: none;"></div>

                <div class="d-flex gap-2 mt-3">
                  <button type="button" class="btn" id="booking_btn" onclick="sendBookingForm()">Book</button>
                  <button type="button" class="btn" id="booking_btn" onclick="clearBookingForm()">Clear Form</button>
                </div>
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
              echo '<p>You have not chosen any dishes yet. <a href="tarilkaMenu.php">Browse the menu</a> or continue to book without a menu.</p>';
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
  
  <div id="booking_success_modal" role="dialog" aria-modal="true" aria-labelledby="booking_success_title"></div>
      


  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/utils.js"></script>
  <script src="bookings_utils/js/book.js"></script>
</body>
</html>
