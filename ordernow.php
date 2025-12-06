<?php 
// File: order.php
// Tidak perlu koneksi database atau header/footer di halaman spesifik ini

// Definisikan variabel warna dari style.css agar bisa digunakan
// Asumsi variabel ini konsisten dengan style.css Anda
$color_primary = '#1C4D4A'; 
$color_secondary = '#5F958F';
$color_background_light = '#F0F5F5'; 
$color_text_dark = '#333333';
$color_text_light = '#ffffff';
$font_main = 'Poppins, sans-serif';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Service Online - BumiKita</title>
    <link rel="stylesheet" href="assest/style.css"> 
    
    <style>
        /* ------------------------- */
        /* KEYFRAMES */
        /* ------------------------- */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0px); }
        }

        /* ------------------------- */
        /* ORDER PAGE STYLES */
        /* ------------------------- */
        .order-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: <?php echo $color_primary; ?>; /* Background hijau tua */
            padding: 50px 20px;
            font-family: <?php echo $font_main; ?>;
        }

        .order-page-container {
            width: 100%;
            max-width: 800px;
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: fadeInDown 0.8s ease-out;
        }

        .order-page h1 {
            color: <?php echo $color_secondary; ?>;
            font-size: 2.5em;
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        .order-page h2 {
            color: <?php echo $color_primary; ?>;
            font-size: 1.2em;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Form Layout */
        .order-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Dua kolom */
            gap: 20px;
            margin-bottom: 30px;
        }

        .order-form-grid input, .order-form-grid select, .order-form-grid textarea {
            font-family: <?php echo $font_main; ?>;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            width: 100%;
            box-sizing: border-box;
            background-color: <?php echo $color_background_light; ?>;
            transition: border-color 0.3s;
        }

        .order-form-grid input:focus, .order-form-grid select:focus, .order-form-grid textarea:focus {
            border-color: <?php echo $color_secondary; ?>;
            outline: none;
        }
        
        .full-width {
            grid-column: 1 / 3; /* Membuat elemen ini mengambil dua kolom penuh */
        }
        
        /* Ilustrasi */
        .illustration-float {
            height: 120px;
            margin-bottom: 20px;
            animation: float 4s ease-in-out infinite;
        }

        /* Tombol */
        .order-page button {
            padding: 15px 40px;
            font-size: 1.1em;
            background-color: <?php echo $color_secondary; ?>;
            color: <?php echo $color_text_light; ?>;
            border-radius: 8px;
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
            font-weight: 700;
        }

        .order-page button:hover {
            background-color: #4a775f;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        /* Responsif */
        @media (max-width: 650px) {
            .order-page-container {
                padding: 30px 20px;
            }
            .order-form-grid {
                grid-template-columns: 1fr; /* Satu kolom di mobile */
            }
            .full-width {
                grid-column: 1 / 2;
            }
        }
    </style>
</head>
<body class="order-page">
    <div class="order-page-container">
        <img src="assest/anak2buangsampah.png" alt="Ilustrasi Order Service" class="illustration-float">

        <h1>Jadwalkan Layanan Anda</h1>
        <h2>Pesan penjemputan sampah rutin atau daur ulang sekarang!</h2>
        
        <form action="submit_order.php" method="POST">
            <div class="order-form-grid">
                
                <select name="service_type" required>
                    <option value="">Pilih Jenis Layanan</option>
                    <option value="rumah_tangga">Rumah Tangga (Rutin)</option>
                    <option value="komersial">Bisnis & Komersial</option>
                    <option value="daur_ulang">Sampah Daur Ulang (Anorganik)</option>
                </select>

                <select name="time_preference" required>
                    <option value="">Pilih Preferensi Waktu Jemput</option>
                    <option value="pagi">Pagi (08:00 - 11:00)</option>
                    <option value="siang">Siang (11:00 - 14:00)</option>
                    <option value="sore">Sore (14:00 - 17:00)</option>
                </select>

                <input type="date" name="pickup_date" placeholder="Tanggal Jemput" required>

                <input type="text" name="address_detail" placeholder="Alamat Singkat (e.g., Blok A no. 12)" required>
                
                <input type="number" name="weight_estimate" placeholder="Estimasi Berat (Kg, isi 0 jika tidak tahu)" min="0">

                <input type="text" name="contact_phone" placeholder="Nomor Telepon Kontak" required>

                <textarea name="notes" placeholder="Catatan Tambahan (Misal: Pagar merah, ada anjing, dll.)" class="full-width" rows="3"></textarea>
            </div>
            
            <button type="submit">Order Now!</button>
        </form>

        <p style="margin-top: 25px; font-size: 0.9em; color: <?php echo $color_text_dark; ?>;">Tim kami akan menghubungi Anda untuk konfirmasi detail jadwal.</p>

    </div>
</body>
</html>