// ---------------------------------------------------------------
// Booking form logic (mirrors the sock-shop checkout.js flow):
//   field change  -> setBookingSessionValue.php  (keeps $_SESSION in sync)
//   Book button   -> setBookingForm.php (validate) -> place_booking.php (save)
// ---------------------------------------------------------------

const BOOKING_FIELDS = [
  "full_name", "email", "phone", "event_date",
  "guests", "venue", "service_id", "notes",
];

// Save a single field into $_SESSION whenever it changes
function updateBookingSessionValue(input) {
  const formData = new FormData();
  formData.append("inputKey", input);
  formData.append("inputValue", document.getElementById(input).value);

  fetch("setBookingSessionValue.php", { method: "POST", body: formData })
    .then((response) => {
      if (!response.ok) throw new Error("Network response was not ok.");
    })
    .catch((error) => console.error("Error:", error));
}

function clearBookingErrors() {
  document.querySelectorAll("#booking_form .error").forEach((el) => (el.textContent = ""));
  const msg = document.getElementById("bookingMessage");
  msg.style.display = "none";
  msg.textContent = "";
}

function clearBookingForm() {
  fetch("clearBookingForm.php", { method: "POST" })
    .then((response) => {
      if (!response.ok) throw new Error("Network response was not ok.");
      const form = document.getElementById("booking_form");
      form.reset();
      form.querySelectorAll("input, select, textarea").forEach((field) => {
        field.value = "";
      });
      clearBookingErrors();
    })
    .catch((error) => console.error("Error:", error));
}

function sendBookingForm() {
  const btn = document.getElementById("booking_btn");
  const formData = new FormData(document.getElementById("booking_form"));

  btn.disabled = true;
  clearBookingErrors();

  fetch("setBookingForm.php", { method: "POST", body: formData })
    .then((response) => response.json())
    .then((data) => {
      if (data.success === "failure") {
        displayBookingErrors(data.errors);
        btn.disabled = false;
      } else {
        submitBooking();
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      btn.disabled = false;
    });
}

function displayBookingErrors(errors) {
  for (const field in errors) {
    const el = document.getElementById(`booking-${field}-error`);
    if (el) el.textContent = errors[field];
  }
}

function showBookingMessage(text) {
  const msg = document.getElementById("bookingMessage");
  msg.textContent = text;
  msg.style.display = "block";
}

function submitBooking() {
  const btn = document.getElementById("booking_btn");

  fetch("cart_codes/place_order.php", { method: "POST" })
    .then((response) => {
      if (response.ok) return response.json();
      throw new Error("Network response was not ok.");
    })
    .then((data) => {
      if (data.status === "success") {
       document.getElementById("booking_success_modal").innerHTML = data.html;
        resetBookingFormFields();
        showBookingSuccess();
      } else if (data.status === "no_login") {
        showBookingMessage("Please log in to complete your booking.");
        showLoginModal();
      } else if (data.status === "invalid") {
        showBookingMessage("Please fill in the form and try again.");
      } else {
        console.error("place_booking.php response:", data); // TEMPORARY: shows data.debug
        showBookingMessage("Something went wrong saving your booking. Please try again.");
      }
      btn.disabled = false;
    })
    .catch((error) => {
      console.error("Error:", error);
      showBookingMessage("Something went wrong. Please try again.");
      btn.disabled = false;
    });
}

// Empty the on-screen form after a successful booking (server already cleared the session)
function resetBookingFormFields() {
  const form = document.getElementById("booking_form");
  form.reset();
  form.querySelectorAll("input, select, textarea").forEach((field) => {
    field.value = "";
  });
  clearBookingErrors();

  // Cart was emptied on the server too
  const summary = document.getElementById("booking_cart_summary");
  if (summary) {
    summary.innerHTML = '<p>You have not chosen any dishes yet. <a href="tarilkaMenu.php">Browse the menu</a> or continue to book without a menu.</p>';
  }
}

function showBookingSuccess() {
  document.getElementById("booking_success_modal").style.display = "block";
  document.getElementById("backdrop").style.display = "block";
}

function closeBookingSuccessModal() {
  document.getElementById("booking_success_modal").style.display = "none";
  document.getElementById("backdrop").style.display = "none";
}
