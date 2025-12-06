<?php 
include 'includes/db_koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BumiKita</title>
    <link rel="stylesheet" href="assest/css/style.css"> 
</head>
<body class="login-body">
    <div class="login-left">
        <img src="assest/logo web remove.png" alt="BumiKita Logo" class="logo-absolute">
        <img src="assest/wanitalp.png" alt="Ilustrasi Login" style="max-width: 80%; height: auto; margin-bottom: 50px;">
        <h2>Starts for free and get attractive offers</h2>
    </div>

    <div class="login-right">
        <h1>Login.</h1>
        
        <div class="social-buttons">
            <button class="google-btn">
                <img src="assest/download.png" alt="Google"> Sign in with Google
            </button>
            <button class="facebook-btn">
                <img src="assest/fb.png" alt="Facebook"> Sign in with Facebook
            </button>
        </div>
        
        <p style="text-align: center; margin-bottom: 20px;">or</p>
        
        <form action="index.php" method="POST" class="login-form">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <div style="margin-bottom: 30px;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="font-size: 0.9em;">Remember me</label>
            </div>
            
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>