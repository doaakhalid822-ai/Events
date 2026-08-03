<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saudi Event Booking System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

    <div class="login-card">
        <a href="index.html">
            <img src="assets/Logo.png" alt="Logo">
        </a>

        <h3 class="fw-bold mb-4" style="color: #4a148c;">Welcome Back</h3>
<form action="http://172.20.10.2/event-system/login_process.php" method="POST">

            <div class="mb-3 text-start">
                <label for="userRole" class="form-label">I am a:</label>
                <select id="userRole" name="userRole" class="form-select" required>
                    <option value="user">User / Customer</option>
                    <option value="admin">System Administrator</option>
                </select>
            </div>

            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="name@example.com" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn-login shadow">Login</button>
        </form>

        <a href="index.html" class="back-home">← Back to Home</a>
    </div>
<script>
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    fetch("http://192.168.137.104/event-system/api/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            email: email,
            password: password
        })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || "Login failed");
            return;
        }

        localStorage.setItem("auth_token", data.token);
        localStorage.setItem("isLoggedIn", "true");
        localStorage.setItem("isAdmin", data.user.role === "admin" ? "true" : "false");
        localStorage.setItem("userId", data.user.id);
        localStorage.setItem("userName", data.user.name);

        alert(data.user.role === "admin" ? "Welcome Admin!" : "Login successful!");

        const params = new URLSearchParams(window.location.search);
        const returnUrl = params.get("return");

        if (returnUrl) {
            window.location.href = returnUrl;
        } else if (data.user.role === "admin") {
            window.location.href = "Admin.php";
        } else {
            window.location.href = "index.html";
        }
    })
    .catch(error => {
        console.error(error);
        alert("Connection error");
    });
});
</script>
</body>
</html>