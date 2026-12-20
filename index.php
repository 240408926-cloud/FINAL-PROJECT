<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BistroMenu - Digital Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <a class="navbar-brand fw-bold" href="index.php">🍽️ BistroMenu</a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <a href="cart.php" class="btn btn-outline-light btn-sm">
            Cart <span id="cart-count" class="badge bg-danger">0</span>
        </a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="orders.php" class="btn btn-outline-light btn-sm">Orders</a>
            <button onclick="logoutUser()" class="btn btn-warning btn-sm">
                Logout (<?= htmlspecialchars($_SESSION['full_name']) ?>)
            </button>
        <?php else: ?>
            <a href="auth.php" class="btn btn-warning btn-sm">Login / Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container py-4">
    <h2 class="mb-3">Our Menu</h2>
    <div class="btn-group mb-4" id="category-tabs">
        <button class="btn btn-outline-dark category-btn active" data-cat="All">All</button>
        <button class="btn btn-outline-dark category-btn" data-cat="Starters">Starters</button>
        <button class="btn btn-outline-dark category-btn" data-cat="Mains">Mains</button>
        <button class="btn btn-outline-dark category-btn" data-cat="Desserts">Desserts</button>
        <button class="btn btn-outline-dark category-btn" data-cat="Drinks">Drinks</button>
    </div>

    <div class="row g-4" id="menu-grid"></div>
</div>

<script src="assets/js/app.js"></script>
<script>
async function loadMenu(category = 'All') {
    const res = await fetch(`api/get_menu.php?category=${encodeURIComponent(category)}`);
    const items = await res.json();
    const grid = document.getElementById('menu-grid');
    grid.innerHTML = items.map(item => `
        <div class="col-md-4 col-sm-6">
            <div class="card h-100 shadow-sm">
                <img src="${item.image_url}" class="card-img-top" alt="${item.name}">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary align-self-start mb-2">${item.category_name}</span>
                    <h5 class="card-title">${item.name}</h5>
                    <p class="card-text text-muted small">${item.description}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <strong>${parseFloat(item.price).toFixed(0)} TL</strong>
                        <button class="btn btn-dark btn-sm" onclick="addToCart(${item.id}, '${item.name.replace(/'/g, "\\'")}', ${item.price})">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        loadMenu(btn.dataset.cat);
    });
});

loadMenu();
</script>
</body>
</html>