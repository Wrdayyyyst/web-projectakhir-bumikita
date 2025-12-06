<?php 
include 'includes/db_koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BumiKita</title>
    <link rel="stylesheet" href="assest/css/style.css"> 
</head>
<body class="signup-body">
    <div class="signup-left">
        <img src="assest/logo web remove.png" alt="BumiKita Logo" class="logo-absolute">
        <img src="assest/wanitalp.png" alt="Ilustrasi Signup" style="max-width: 80%; height: auto; margin-bottom: 50px;">
        <h2>Starts for free and get attractive offers</h2>
    </div>

    <div class="signup-right">
        <h1>Get's started.</h1>
        <p>Already have an account? <a href="login.php" style="color: var(--color-light);">Log In</a></p>
        
        <div class="social-buttons">
            <button class="google-btn">
                <img src="assest/download.png" alt="Google"> Sign up with Google
            </button>
            <button class="facebook-btn">
                <img src="assest/fb.png" alt="Facebook"> Sign up with Facebook
            </button>
        </div>
        
        <p style="text-align: center; margin-bottom: 20px;">or</p>
        
        <form action="register_user.php" method="POST" class="signup-form">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <div style="margin-bottom: 30px;">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms" style="font-size: 0.9em;">I agree to platform <a href="#">Terms of service</a> and <a href="#">Privacy policy</a></label>
            </div>
            
            <button type="submit">Sign up!</button>
        </form>
    </div>
</body>
</html>