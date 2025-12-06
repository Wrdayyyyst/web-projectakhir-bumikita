<?php 
include 'includes/db_koneksi.php';
include 'includes/header.php';
?>

<div class="contact-page">
    
    <div class="background-illustrations">
        <img src="assest/sampul.jpg" alt="Ilustrasi Kontak" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.8;">
    </div>
    
    <div class="contact-form-container">
        <h1>CONTACT</h1>
        
        <form action="submit_contact.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 5px;">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="username" style="display: block; margin-bottom: 5px;">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="message" style="display: block; margin-bottom: 5px;">Message</label>
                <textarea id="message" name="message" required style="height: 150px;"></textarea>
            </div>

            <button type="submit">Kirim</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px; font-size: 0.9em; color: #555;">Kirimkan saran, kritik, maupun pendapat Anda. Silakan hubungi kami kapan saja, kami siap melayani dan segera merespons.</p>
    </div>
</div>

<?php 
include 'includes/footer.php';
?>