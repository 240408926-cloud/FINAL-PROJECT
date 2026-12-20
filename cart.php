<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - BistroMenu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand fw-bold" href="index.php">🍽️ BistroMenu</a>
    <a href="index.php" class="btn btn-outline-light btn-sm">Back to Menu</a>
</nav>

<div class="container py-4" style="max-width: 720px;">
    <h2 class="mb-3">Shopping Cart</h2>
    <div id="msg-box" class="alert d-none"></div>
    <div id="cart-items"></div>
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <h4>Total: <span id="cart-total">0</span> TL</h4>
        <button class="btn btn-success btn-lg" onclick="placeOrder()">Place Order</button>
    </div>
</div>

<script src="assets/js/app.js"></script>
<script>
function renderCart() {
    const cart = getCart();
    const container = document.getElementById('cart-items');
    let total = 0;

    if (cart.length === 0) {
        container.innerHTML = '<p class="text-muted">Your cart is empty.</p>';
        document.getElementById('cart-total').textContent = '0';
        return;
    }

    container.innerHTML = cart.map((item, idx) => {
        total += item.price * item.qty;
        return `
        <div class="card mb-2 p-3 d-flex flex-row justify-content-between align-items-center">
            <div>
                <h6 class="mb-0">${item.name}</h6>
                <small class="text-muted">${parseFloat(item.price).toFixed(0)} TL each</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-dark btn-sm" onclick="changeQty(${idx}, -1)">-</button>
                <span>${item.qty}</span>
                <button class="btn btn-outline-dark btn-sm" onclick="changeQty(${idx}, 1)">+</button>
                <button class="btn btn-outline-danger btn-sm ms-2" onclick="removeItem(${idx})">✕</button>
            </div>
        </div>`;
    }).join('');

    document.getElementById('cart-total').textContent = total.toFixed(0);
}

function changeQty(idx, delta) {
    const cart = getCart();
    cart[idx].qty += delta;
    if (cart[idx].qty <= 0) cart.splice(idx, 1);
    saveCart(cart);
    renderCart();
}

function removeItem(idx) {
    const cart = getCart();
    cart.splice(idx, 1);
    saveCart(cart);
    renderCart();
}

async function placeOrder() {
    const cart = getCart();
    const msg = document.getElementById('msg-box');
    if (cart.length === 0) return;

    const res = await fetch('api/place_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ items: cart })
    });
    const data = await res.json();

    if (res.status === 401) {
        window.location.href = 'auth.php';
        return;
    }
    if (!res.ok) {
        msg.className = 'alert alert-danger';
        msg.textContent = data.error || 'Could not place order.';
        return;
    }

    localStorage.removeItem('cart');
    msg.className = 'alert alert-success';
    msg.textContent = `Order #${data.order_id} placed! Total: ${data.total} TL`;
    renderCart();
}

renderCart();
</script>
</body>
</html>