<?php 
// File: welcome.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di BumiKita</title>
    <link rel="stylesheet" href="assest/style.css"> 
    
    <style>
        /* Mendefinisikan variabel warna dari style.css agar bisa digunakan */
        :root {
            --color-primary: #1C4D4A; 
            --color-secondary: #5F958F;
            --color-background-light: #F0F5F5; 
            --color-text-dark: #333333;
            --color-text-light: #ffffff;
            --font-main: 'Poppins', sans-serif;
        }

        /* ------------------------- */
        /* KEYFRAMES UNTUK ANIMASI */
        /* ------------------------- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes buttonHover {
            0% { transform: translateY(0); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
            100% { transform: translateY(-3px); box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25); }
        }
        
        /* ------------------------- */
        /* WELCOME SCREEN STYLES */
        /* ------------------------- */
        .welcome-screen {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: var(--color-background-light); 
            padding: 20px;
            font-family: var(--font-main);
            animation: fadeIn 1s ease-out; /* Animasi fade-in saat halaman dimuat */
        }

        .welcome-screen h1 {
            font-size: 3.5em;
            color: var(--color-primary);
            margin-bottom: 10px;
            font-weight: 800;
        }

        .welcome-screen p {
            font-size: 1.2em;
            color: var(--color-text-dark);
            margin-bottom: 40px;
            max-width: 600px;
            animation: fadeIn 1.5s ease-out;
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        
        /* Gaya Tombol Umum */
        .action-buttons button {
            cursor: pointer;
            border: none;
            padding: 15px 30px;
            font-size: 1.1em;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Tombol Sign Up */
        .action-buttons .signup-btn {
            background-color: var(--color-secondary);
            color: var(--color-text-light);
        }
        
        .action-buttons .signup-btn:hover {
            animation: buttonHover 0.3s forwards; /* Menerapkan animasi saat hover */
            background-color: #4a775f;
        }

        /* Tombol Login */
        .action-buttons .login-btn {
            background-color: white;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
        }

        .action-buttons .login-btn:hover {
            animation: buttonHover 0.3s forwards; /* Menerapkan animasi saat hover */
            background-color: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
        }

        /* Responsif */
        @media (max-width: 600px) {
            .welcome-screen h1 {
                font-size: 2.5em;
            }
            .action-buttons {
                flex-direction: column;
                width: 80%;
            }
            .action-buttons a {
                width: 100%;
            }
            .action-buttons button {
                width: 100%;
            }
        }
    </style>
</head>
<body class="welcome-screen">
    <img 
        src="assest/logo web remove.png" 
        alt="BumiKita Logo" 
        style="height: 100px; margin-bottom: 30px; animation: fadeIn 0.8s ease-out;"
    >
    
    <h1>Selamat Datang di BumiKita!</h1>
    <p>Ayo bergabung bersama kami untuk mengelola sampah Anda dengan lebih mudah dan mendukung lingkungan yang lebih bersih dan sehat.</p>
    
    <div class="action-buttons">
        <a href="signup.php">
            <button class="signup-btn">Daftar Sekarang (Sign Up)</button>
        </a>
        <a href="login.php">
            <button class="login-btn">Masuk (Login)</button>
        </a>
    </div>
</body>
</html>