<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>Login / Register</title>
    <link rel="stylesheet" href="styles/login-register/login-register.css">
    <link rel="stylesheet" href="styles/Base/root.css">
    <link rel="stylesheet" href="styles/Base/body.css">
</head>
<body>

<?php if (!isset($_SESSION['user_id'])): ?>

<div class="loginSection">
    <h2>ورود به حساب کاربری</h2>
    <p>Log in to your account</p>
    <div class="inputSection">
        <input type="text" id="loginUser" placeholder=" نام کاربری حساب ( انگلیسی ) ">
        <input type="password" id="loginPass" placeholder="رمز عبور حساب ( انگلیسی )">
    </div>
    <button onclick="login()">ورود به حساب کاربری</button>
</div>

<div class="registerSection">
    <h2>ساخت حساب کاربری</h2>
    <p>Create an account</p>
    <div class="inputSection">
        <input type="text" id="regUser" placeholder=" نام کاربری حساب ( انگلیسی ) ">
        <input type="password" id="regPass" placeholder="رمز عبور حساب ( انگلیسی )">
    </div>
    <button onclick="register()">ساخت حساب کاربری</button>
</div>

<?php else: ?>
<p>شما وارد شدید</p>
<a href="index.php">ورود به صفحه اصلی</a>
<?php endif; ?>

<script>

function register() {
    let u = document.getElementById("regUser").value;
    let p = document.getElementById("regPass").value;

    fetch("register.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "username=" + u + "&password=" + p
    })
    .then(r => r.text())
    .then(res => {
        if (res === "success") window.location.href = "index.php";
        else alert(res);
    });
}

function login() {
    let u = document.getElementById("loginUser").value;
    let p = document.getElementById("loginPass").value;

    fetch("login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "username=" + u + "&password=" + p
    })
    .then(r => r.text())
    .then(res => {
        if (res === "success") window.location.href = "index.php";
        else alert(res);
    });
}

</script>

</body>
</html>