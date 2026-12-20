const getCart = () => JSON.parse(localStorage.getItem('cart') || '[]');

const saveCart = (cart) => {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
};

function updateCartBadge() {
    const badge = document.getElementById('cart-count');
    if (!badge) return;
    const total = getCart().reduce((sum, item) => sum + item.qty, 0);
    badge.textContent = total;
}

function addToCart(id, name, price) {
    const cart = getCart();
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ id, name, price: parseFloat(price), qty: 1 });
    }
    saveCart(cart);
}

async function logoutUser() {
    await fetch('api/auth_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'logout' })
    });
    window.location.href = 'index.php';
}

document.addEventListener('DOMContentLoaded', updateCartBadge);