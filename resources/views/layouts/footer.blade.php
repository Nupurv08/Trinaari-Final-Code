<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<footer class="main-footer" style="background-color: #0b3d2e; color: #ffffff; padding: 80px 0; font-family: 'Montserrat', sans-serif; width: 100%; box-sizing: border-box; border-top: 1px solid rgba(197, 160, 89, 0.2);">
    
    <div style="max-width: 1300px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; padding: 0 40px;">
        
        <div style="flex: 1.2; min-width: 300px; margin-bottom: 30px;">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 34px; letter-spacing: 3px; margin: 0; color: #fff; text-transform: uppercase; line-height: 1;">
                TRINAARI<br>
                <span style="font-size: 11px; color: #c5a059; letter-spacing: 7px; font-weight: 400; font-family: 'Montserrat', sans-serif;">FASHIONS</span>
            </h2>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.7); line-height: 1.8; margin: 25px 0; max-width: 350px;">
                Celebrating the timeless elegance of Indian heritage through handcrafted sarees and fine jewellery.
            </p>
            <div style="display: flex; gap: 15px;">
                <a href="https://www.instagram.com/trinaari_fashion_/" target="_blank" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://wa.me/919471160966" target="_blank" class="social-icon"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.facebook.com/profile.php?id=61576204234900" target="_blank" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>

        <div style="flex: 1; min-width: 250px; border-left: 1px solid rgba(255,255,255,0.1); padding-left: 50px; margin-bottom: 30px;" class="footer-col">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #c5a059; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px;">CONTACT US</h3>
            <ul style="list-style: none; padding: 0; font-size: 13px; color: rgba(255, 255, 255, 0.7); line-height: 2.2;">
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px;"><i class="fa-solid fa-location-dot" style="color: #c5a059; margin-top: 5px;"></i> Dhanbad, Jharkhand, India.</li>
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px;"><i class="fa-regular fa-envelope" style="color: #c5a059; margin-top: 5px;"></i> support@trinaarifashions.com</li>
                <li style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px;"><i class="fa-brands fa-whatsapp" style="color: #c5a059; margin-top: 5px;"></i> +91 - 9471160966</li>
            </ul>
        </div>

        <div style="flex: 1; min-width: 250px; border-left: 1px solid rgba(255,255,255,0.1); padding-left: 50px; margin-bottom: 30px;" class="footer-col">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #c5a059; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px;">QUICK LINKS</h3>
            <div style="display: flex; flex-direction: column; gap: 18px;">
                <a href="{{ url('/') }}#about-us" class="footer-link">About Us</a>
                <a href="https://docs.google.com/document/d/1Uid4crckSu_R1w8XLHHrvsSOEEINUehSDAeAAgkTWrw/edit?usp=sharing" target="_blank" class="footer-link">Privacy Policy</a>
                <a href="{{ route('return.policy') }}" class="footer-link">Return Policy</a>
                <a href="{{ route('shipping.policy') }}" class="footer-link">Shipping Policy</a>
                <a href="{{ url('/terms-and-condition') }}" class="footer-link">Terms & Condition</a>
            </div>
        </div>
    </div>

    <div style="max-width: 1300px; margin: 40px auto 0; padding: 25px 40px 0; border-top: 1px solid rgba(255,255,255,0.05); text-align: center;">
        <p style="font-size: 11px; color: rgba(255, 255, 255, 0.4); letter-spacing: 1px; margin: 0;">&copy; 2026 TRINAARI FASHIONS. ALL RIGHTS RESERVED.</p>
    </div>
</footer>

<style>
/* Smooth Scroll Effect */
html { scroll-behavior: smooth; }

.footer-link {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: 0.3s ease;
}

.footer-link:hover {
    color: #c5a059 !important;
    padding-left: 5px;
}

.social-icon {
    color: #c5a059; 
    border: 1px solid rgba(197, 160, 89, 0.3); 
    width: 35px; 
    height: 35px; 
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    text-decoration: none;
    transition: 0.3s;
}

.social-icon:hover {
    background: #c5a059;
    color: #0b3d2e;
    border-color: #c5a059;
}

@media (max-width: 768px) {
    .footer-col {
        border-left: none !important;
        padding-left: 0 !important;
        margin-top: 30px;
    }
}
</style>