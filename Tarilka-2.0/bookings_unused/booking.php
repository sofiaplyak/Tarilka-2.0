<?php
session_start();
require '../db_connect.php';
if (!isset($conn)) {   // db_connect.php may only define the credentials
    $conn = new mysqli($servername, $username, $password, 'tarilka_db');
}

$items = $_SESSION['booking_items'] ?? [];
$total = 0;
foreach ($items as $it) $total += $it['qty'] * $it['price'];

$services = $conn->query("SELECT id, title FROM services ORDER BY sort_order");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book Tarilka</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --t-yellow:#FFD84D; --t-blue:#1B3FD0; --t-ink:#14172B; --t-paper:#FFFBEA; }
    body { background:var(--t-yellow); color:var(--t-ink); }
    .t-title { color:var(--t-blue); font-weight:800; letter-spacing:.02em; }
    .t-panel { background:var(--t-paper); border:2px solid var(--t-ink); border-radius:18px; padding:1.5rem; }
    .btn-tarilka { background:var(--t-blue); color:#fff; border:2px solid var(--t-ink); border-radius:999px; padding:.6rem 1.6rem; font-weight:700; }
    .btn-tarilka:hover { background:var(--t-ink); color:#fff; }
    .form-control, .form-select { border:2px solid var(--t-ink); border-radius:12px; background:#fff; }
    .form-control:focus, .form-select:focus { border-color:var(--t-blue); box-shadow:0 0 0 .2rem rgba(27,63,208,.25); }
    .dish-row { display:flex; align-items:center; gap:.75rem; padding:.75rem 0; border-bottom:1px dashed var(--t-ink); }
    .dish-row:last-child { border-bottom:0; }
    .dish-name { flex:1; font-weight:600; }
    .qty-btn { width:2rem; height:2rem; border-radius:50%; border:2px solid var(--t-ink); background:#fff; font-weight:700; line-height:1; }
    .qty-btn:hover { background:var(--t-yellow); }
    .remove-btn { border:0; background:none; color:#b3261e; font-size:1.2rem; }
    #bookingMessage:empty { display:none; }
  </style>
</head>
<body>
<div class="container py-5">
  <h1 class="t-title display-5 mb-1">TARILKA</h1>
  <p class="mb-4 fs-5">Book us for your event. We bring the kitchen to you.</p>

  <div class="row g-4">
    <!-- Booking details -->
    <div class="col-lg-7">
      <form id="bookingForm" class="t-panel" novalidate>
        <h2 class="h4 mb-3">Event details</h2>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="full_name">Full name</label>
            <input class="form-control" id="full_name" name="full_name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="phone">Phone</label>
            <input class="form-control" id="phone" name="phone" type="tel" required>
          </div>
          <div class="col-12">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" required>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="event_date">Date</label>
            <input class="form-control" id="event_date" name="event_date" type="date" min="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="event_time">Start time</label>
            <input class="form-control" id="event_time" name="event_time" type="time" required>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="guests">Guests</label>
            <input class="form-control" id="guests" name="guests" type="number" min="1" required>
          </div>
          <div class="col-12">
            <label class="form-label" for="address">Event address</label>
            <input class="form-control" id="address" name="address" required>
          </div>
          <div class="col-12">
            <label class="form-label" for="service_id">Service</label>
            <select class="form-select" id="service_id" name="service_id" required>
              <option value="">Choose a service</option>
              <?php while ($s = $services->fetch_assoc()): ?>
                <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['title']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label" for="notes">Notes (allergies, setup, anything else)</label>
            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
          </div>
        </div>
        <div id="bookingMessage" class="alert mt-3" role="alert"></div>
        <button type="submit" class="btn btn-tarilka mt-3">Send booking request</button>
      </form>
    </div>

    <!-- Selected dishes (from $_SESSION) -->
    <div class="col-lg-5">
      <div class="t-panel">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h4 mb-0">Your dishes</h2>
          <a href="menu.php" class="link-dark">Add more</a>
        </div>
        <div id="dishList">
          <?php if (!$items): ?>
            <p class="mb-0 py-3">No dishes yet. <a href="menu.php">Pick some from the menu.</a></p>
          <?php else: foreach ($items as $id => $it): ?>
            <div class="dish-row" data-id="<?= (int)$id ?>" data-price="<?= $it['price'] ?>">
              <span class="dish-name"><?= htmlspecialchars($it['name']) ?></span>
              <button type="button" class="qty-btn" data-delta="-1" aria-label="Decrease quantity">−</button>
              <span class="qty" aria-live="polite"><?= (int)$it['qty'] ?></span>
              <button type="button" class="qty-btn" data-delta="1" aria-label="Increase quantity">+</button>
              <button type="button" class="remove-btn" aria-label="Remove dish">&times;</button>
            </div>
          <?php endforeach; endif; ?>
        </div>
        <div class="d-flex justify-content-between fw-bold fs-5 pt-3">
          <span>Estimated total</span>
          <span id="total">€<?= number_format($total, 2) ?></span>
        </div>
        <p class="small mt-2 mb-0">The final price is confirmed by our team after we review your request.</p>
      </div>
    </div>
  </div>
</div>

<script>
const dishList = document.getElementById('dishList');
const totalEl  = document.getElementById('total');
const msgBox   = document.getElementById('bookingMessage');

function postAction(data) {
  const fd = new FormData();
  Object.entries(data).forEach(([k, v]) => fd.append(k, v));
  return fetch('bookingActions.php', { method: 'POST', body: fd }).then(r => r.json());
}

function recalc() {
  let total = 0;
  dishList.querySelectorAll('.dish-row').forEach(row => {
    total += parseFloat(row.dataset.price) * parseInt(row.querySelector('.qty').textContent, 10);
  });
  totalEl.textContent = '€' + total.toFixed(2);
  if (!dishList.querySelector('.dish-row')) {
    dishList.innerHTML = '<p class="mb-0 py-3">No dishes yet. <a href="menu.php">Pick some from the menu.</a></p>';
  }
}

dishList.addEventListener('click', e => {
  const row = e.target.closest('.dish-row');
  if (!row) return;
  const id = row.dataset.id;
  const qtyEl = row.querySelector('.qty');

  if (e.target.classList.contains('remove-btn')) {
    postAction({ action: 'remove', item_id: id }).then(() => { row.remove(); recalc(); });
  } else if (e.target.classList.contains('qty-btn')) {
    const qty = parseInt(qtyEl.textContent, 10) + parseInt(e.target.dataset.delta, 10);
    postAction({ action: 'setQty', item_id: id, qty }).then(() => {
      if (qty < 1) row.remove(); else qtyEl.textContent = qty;
      recalc();
    });
  }
});

document.getElementById('bookingForm').addEventListener('submit', e => {
  e.preventDefault();
  msgBox.className = 'alert mt-3';
  fetch('bookingSubmit.php', { method: 'POST', body: new FormData(e.target) })
    .then(r => r.json())
    .then(res => {
      if (res.ok) {
        msgBox.classList.add('alert-success');
        msgBox.textContent = 'Request sent. Your booking number is #' + res.booking_id + '. We will contact you soon.';
        e.target.reset();
        dishList.innerHTML = '';
        recalc();
      } else {
        msgBox.classList.add('alert-danger');
        msgBox.innerHTML = res.errors.map(x => '<div>' + x + '</div>').join('');
      }
    })
    .catch(() => {
      msgBox.classList.add('alert-danger');
      msgBox.textContent = 'Something went wrong. Please try again.';
    });
});
</script>
</body>
</html>
