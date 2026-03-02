<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - NSP Gadgets</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="offline.css">
</head>
<body>
<header>
  <div class="header-container">
    <div class="logo">
      <h1><i class="fas fa-home"></i> NSP Gadgets</h1>
      <span class="tagline">Smart Living, Simplified</span>
    </div>
    <nav class="main-nav">
      <ul>
        <li><a href="bedroom.html"><i class="fas fa-bed"></i> Bedroom</a></li>
        <li><a href="livingroom.html"><i class="fas fa-couch"></i> Living Room</a></li>
        <li><a href="hall.html"><i class="fas fa-door-open"></i> Hall</a></li>
        <li><a href="enterimentroom.html"><i class="fas fa-tv"></i> Entertainment</a></li>
        <li><a href="swimmingpool.html"><i class="fas fa-swimming-pool"></i> Pool</a></li>
        <li><a href="garden.html"><i class="fas fa-seedling"></i> Garden</a></li>
        <li><a href="garage.html"><i class="fas fa-car"></i> Garage</a></li>
        <li><a href="kitchen.html"><i class="fas fa-utensils"></i> Kitchen</a></li>
        <li><a href="bathroom.html"><i class="fas fa-bath"></i> Bathroom</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <a href="index.html" class="cart-btn">
        <i class="fas fa-home"></i>
      </a>
      <a href="cart.php" class="cart-btn">
        <i class="fas fa-shopping-cart"></i>
        <span id="cartCount">0</span>
      </a>
    </div>
  </div>
  <button class="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
  </button>
  </header>

<main class="featured" style="max-width:900px">
  <div class="section-header">
    <h2><i class="fas fa-shopping-cart"></i> Your Cart</h2>
    <p>Review your items and place your order</p>
  </div>

  <div id="cart-items"></div>
  <h3 id="total" style="margin-top:20px"></h3>

  <form id="orderForm" method="post" action="submit_order.php" style="margin-top:20px">
    <input type="text" name="name" placeholder="Your Name" required>
    <br><br>
    <input type="email" name="email" placeholder="Your Email" required>
    <br><br>
    <input type="hidden" name="items" id="itemsInput">
    <input type="hidden" name="total" id="totalInput">
    <button type="submit" name="submit_order"><i class="fas fa-credit-card"></i> Place Order</button>
  </form>

  <br>
  <button onclick="printBill()"><i class="fas fa-print"></i> Print Bill</button>
</main>

<div class="floating-actions">
  <button class="mode-toggle-btn" onclick="toggleMode()" title="Toggle Theme">
    <i class="fas fa-moon"></i>
  </button>
  <button class="back-to-top" onclick="scrollToTop()" title="Back to Top">
    <i class="fas fa-arrow-up"></i>
  </button>
</div>

<script src="jss/scripts.js"></script>
<script>
// Populate cart UI and hidden form fields, and submit via AJAX to api/add_order.php
document.addEventListener('DOMContentLoaded', function(){
  populateCart('cart-items','total','itemsInput','totalInput');
  updateCartCount();
  if(localStorage.getItem('mode') === 'light'){
    document.body.classList.add('light-mode');
  }

  const orderForm = document.getElementById('orderForm');
  if (!orderForm) return;

  orderForm.addEventListener('submit', function(e){
    // Attempt AJAX submit; keep non-JS fallback (form action) if anything goes wrong
    e.preventDefault();

    const name = (orderForm.querySelector('input[name="name"]') || {}).value || '';
    const email = (orderForm.querySelector('input[name="email"]') || {}).value || '';
    const itemsRaw = document.getElementById('itemsInput') ? document.getElementById('itemsInput').value : '[]';
    const totalRaw = document.getElementById('totalInput') ? document.getElementById('totalInput').value : '0';

    let items = [];
    try { items = JSON.parse(itemsRaw || '[]'); } catch (err) { items = []; }
    const total = parseFloat(totalRaw) || 0;

    const submitBtn = orderForm.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Placing order...';
    }

    fetch('api/add_order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: name, email: email, items: JSON.stringify(items), total: total })
    })
    .then(r => r.json())
    .then(data => {
      if (data && data.success) {
        // If API returned an id, redirect to bill page for that order
        if (data.id) {
          if (submitBtn) submitBtn.innerHTML = '<i class="fas fa-check"></i> Placed';
          showEnhancedNotification('Order placed successfully!', 'success');
          // small delay so the toast is visible before redirect
          setTimeout(() => window.location.href = 'bill.php?order_id=' + encodeURIComponent(data.id), 700);
          return;
        }
        // Otherwise, show a confirmation toast then fallback to server form submit
        if (submitBtn) submitBtn.innerHTML = '<i class="fas fa-check"></i> Placed';
        showEnhancedNotification('Order placed successfully! Redirecting...', 'success');
        setTimeout(() => orderForm.submit(), 800);
      } else {
        throw new Error((data && data.error) || 'Order failed');
      }
    })
    .catch(err => {
      console.error('AJAX order error:', err);
      // Re-enable submit and fall back to normal POST so server-side still works
      if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = '<i class="fas fa-credit-card"></i> Place Order'; }
      // fallback: submit the form normally
      orderForm.submit();
    });
  });
});
</script>
</body>
</html>