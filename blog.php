<?php 
include 'includes/db_koneksi.php';
include 'includes/header.php';
?>

<div class="blog-page">
    <h1>BLOG</h1>
    
    <div class="blog-posts-container">
        
        <div class="blog-post-card">
            <img src="assest/blog1.jpg" alt="Poster Daur Ulang">
            <p>Daur Ulang untuk Bumi Kita</p>
            <button>Read More</button>
        </div>

        <div class="blog-post-card">
            <img src="assest/blog3.png" alt="Orang Memilah Sampah">
            <p>Kegiatan Lapangan Pemilahan Sampah</p>
            <button>Read More</button>
        </div>
        
        <div class="blog-post-card">
            <img src="assest/blog5.png" alt="Diagram Alir Sampah">
            <p>Mengoptimalkan Pengelolaan Sampah Rumah Tangga</p>
            <button>Read More</button>
        </div>

        <div class="blog-post-card">
            <img src="assest/blog2.jpeg" alt="Apa itu 3R">
            <p>Apa itu 3R? Reduce, Reuse, Recycle!</p>
            <button>Read More</button>
        </div>
        
    </div>
    
    <div class="pagination-dots" style="text-align: center; margin-top: 30px;">
        <span style="display: inline-block; width: 10px; height: 10px; background-color: var(--color-secondary); border-radius: 50%; margin: 0 5px;"></span>
        <span style="display: inline-block; width: 10px; height: 10px; background-color: #ccc; border-radius: 50%; margin: 0 5px;"></span>
        <span style="display: inline-block; width: 10px; height: 10px; background-color: #ccc; border-radius: 50%; margin: 0 5px;"></span>
    </div>
</div>

<?php 
include 'includes/footer.php';
?>