<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Sign Up - BistroMenu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 460px;">
    <a href="index.php" class="text-decoration-none d-block mb-3">← Back to Menu</a>
    <div class="card shadow-sm p-4">
        <ul class="nav nav-pills nav-fill mb-3">
            <li class="nav-item">
                <button class="nav-link active" id="tab-login" onclick="switchMode('login')">Login</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tab-register" onclick="switchMode('register')">Sign Up</button>
            </li>
        </ul>

        <div id="alert-box" class="alert alert-danger d-none"></div>

        <form id="auth-form">
            <div class="mb-3 d-none" id="name-group">
                <label class="form-label">Full Name</label>
                <input type="text" id="full_name" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100" id="submit-btn">Login</button>
        </form>
    </div>
</div>

<script>
let mode = 'login';

function switchMode(newMode) {
    mode = newMode;
    document.getElementById('tab-login').classList.toggle('active', mode === 'login');
    document.getElementById('tab-register').classList.toggle('active', mode === 'register');
    document.getElementById('name-group').classList.toggle('d-none', mode === 'login');
    document.getElementById('submit-btn').textContent = mode === 'login' ? 'Login' : 'Create Account';
}

document.getElementById('auth-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const alertBox = document.getElementById('alert-box');
    alertBox.classList.add('d-none');

    const payload = {
        action: mode,
        full_name: document.getElementById('full_name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
    };

    const res = await fetch('api/auth_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (!res.ok) {
        alertBox.textContent = data.error || 'Something went wrong.';
        alertBox.classList.remove('d-none');
        return;
    }

    window.location.href = 'index.php';
});
</script>
</body>
</html>