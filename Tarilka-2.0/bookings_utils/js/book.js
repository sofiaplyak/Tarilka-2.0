
const dishList = document.getElementById('dishList');
const totalEl = document.getElementById('total');
const msgBox = document.getElementById('bookingMessage');

function postAction(data){
    const fd = new FormData();
    Object.entries(data).forEach(([k,v]) => fd.append(k,v));
    return fetch('bookingActions.php', {
        method: 'POST',
        body: fd,
    })
    .then(r => r.json());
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