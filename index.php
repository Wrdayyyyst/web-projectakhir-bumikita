<?php 
include 'includes/db_koneksi.php';
include 'includes/header.php';
?>

<section class="hero-section" style="background-image: url('assest/sampul.jpg');">
    <div class="hero-content">
        <h1>Take out the trash,<br>Take care of the Earth</h1>
        <p>Our healthy earth is healthy</p>
        <button>Read More</button>
    </div>
</section>

<section class="order-service-online">
    <h2>Order Service Online</h2>
    <div class="order-form-container">
        <input type="text" placeholder="Pilih Waktu">
        <input type="date">
        
                <a href="ordernow.php">
            <button>Order Now</button>
        </a>
        
        <img src="assest/anak2buangsampah.png" alt="Ilustrasi Order">
    </div>
</section>

<section class="various-services">
    <h2>Berbagai Layanan Kami Untuk Masyarakat</h2>
    <div class="service-cards">
        <div class="card">
            <h3>Layanan untuk Individu dan Rumah Tangga</h3>
            <p>Solusi lengkap penjemputan sampah rutin untuk rumah, apartemen, dan lingkungan perumahan, memastikan kebersihan dan pengelolaan sampah yang efisien.</p>
            <button>Read More</button>
        </div>
        <div class="card">
            <h3>Layanan untuk Bisnis & Komersial</h3>
            <p>Menyediakan sistem manajemen sampah berskala besar, disesuaikan untuk kebutuhan kantor, restoran, mall, dan industri dengan penanganan limbah khusus.</p>
            <button>Read More</button>
        </div>
        <div class="card">
            <h3>Layanan Jemput Sampah (Bisa Sampah Daur Ulang)</h3>
            <p>Jadwalkan penjemputan sampah anorganik (plastik, kertas, logam) langsung dari lokasi Anda. Sampah Anda diubah menjadi nilai ekonomis atau poin reward.</p>
            <button>Read More</button>
        </div>
        <div class="card">
            <h3>Daur Ulang dan Teknologi Pengolahan</h3>
            <p>Menggunakan teknologi canggih untuk mengubah limbah menjadi produk bernilai tinggi atau energi. Kami fokus pada pengurangan volume sampah yang berakhir di TPA.</p>
            <button>Read More</button>
        </div>
    </div>
</section>

<section class="about-us">
    <div class="text-content">
        <h2>BUMI SEHAT BERSAMA KITA</h2>
        <p>Website kami hadir untuk menyederhanakan pengelolaan sampah Anda. Kami menghubungkan Anda dengan layanan penjemputan sampah, edukasi daur ulang, dan data lingkungan yang transparan. Mari bersama wujudkan lingkungan yang lebih bersih dan berkelanjutan. Kami percaya bahwa setiap keping sampah memiliki cerita dan potensi. Melalui platform digital ini, kami mengajak Anda untuk menjadi bagian dari revolusi pengelolaan sampah. Kami bukan hanya sekadar layanan, melainkan sebuah gerakan. Bersama-sama, kita akan menciptakan sistem yang transparan, efisien, dan memberdayakan, sehingga setiap sampah yang Anda buang menjadi langkah nyata menuju bumi yang lebih sehat dan masa depan yang lebih cerah.</p>
        <button>Read More</button> </div>
    <div class="image-content">
        <div class="image-grid-4">
            <img src="assest/kegiatan1.jpeg" alt="Kegiatan 1">
            <img src="assest/kegiatan2.jpeg" alt="Kegiatan 2">
            <img src="assest/kegiatan3.jpeg" alt="Kegiatan 3">
            <img src="assest/kegiatan4.jpeg" alt="Kegiatan 4">
        </div>
    </div>
</section>

<section class="home-contact-form">
    <div class="map-and-illustration">
        <img src="assest/petalokasi.png" alt="Peta Lokasi">
    </div>
    <div class="form-content">
        <h2>APA YANG INGIN KAMU TANYAKAN KAMI SIAP MELAYANI</h2>
        <input type="email" placeholder="Email">
        <input type="text" placeholder="Username">
        <textarea placeholder="Message"></textarea>
        <button>Kirim</button>
    </div>
</section>

<?php 
include 'includes/footer.php';
?>