<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - BistroMenu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand fw-bold" href="index.php">🍽️ BistroMenu</a>
    <div class="d-flex gap-2">
        <a href="cart.php" class="btn btn-outline-light btn-sm">Cart</a>
        <a href="index.php" class="btn btn-outline-light btn-sm">Back to Menu</a>
    </div>
</nav>

<div class="container py-4" style="max-width: 780px;">
    <h2 class="mb-3">My Order History</h2>
    <div id="orders-list"></div>
</div>

<script>
async function loadOrders() {
    const res = await fetch('api/get_orders.php');
    const orders = await res.json();
    const list = document.getElementById('orders-list');

    if (!orders.length) {
        list.innerHTML = '<p class="text-muted">You have no orders yet.</p>';
        return;
    }

    list.innerHTML = orders.map(o => `
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Order #${o.id}</strong>
                <span class="badge bg-primary">${o.status}</span>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-2">
                    ${o.items.map(i => `<li>${i.quantity}× ${i.name} — ${parseFloat(i.unit_price).toFixed(0)} TL</li>`).join('')}
                </ul>
                <div class="d-flex justify-content-between border-top pt-2">
                    <small class="text-muted">${o.created_at}</small>
                    <strong>Total: ${parseFloat(o.total_price).toFixed(0)} TL</strong>
                </div>
            </div>
        </div>
    `).join('');
}

loadOrders();
</script>
</body>
</html>