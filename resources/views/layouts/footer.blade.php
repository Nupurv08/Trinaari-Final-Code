<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<footer class="main-footer" style="background-color: #0b3d2e; color: #ffffff; padding-top: 80px; font-family: 'Montserrat', sans-serif; width: 100%; border-top: 1px solid rgba(197, 160, 89, 0.2);">
    <div class="footer-container" style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; padding: 0 20px 60px;">
        
        <div class="footer-col">
            <div class="footer-logo" style="margin-bottom: 20px;">
                <img src="{{ asset('images/tinaarilogo.webp') }}" alt="Trinaari Logo" style="height: 60px !important; width: auto !important; display: block !important; margin-bottom: 15px;">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 26px; letter-spacing: 2px; margin: 0; color: #fff; text-transform: uppercase;">
                    TRINAARI<span style="display: block; font-size: 10px; color: #c5a059; letter-spacing: 5px;">FASHIONS</span>
                </h2>
            </div>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.7); line-height: 1.8;">
                Celebrating the timeless elegance of Indian heritage through handcrafted sarees and fine jewellery. Made for the modern woman with a royal soul.
            </p>
            <div class="social-icons" style="display: flex; gap: 15px; margin-top: 25px;">
                <a href="#" style="width: 35px; height: 35px; border: 1px solid rgba(197, 160, 89, 0.4); display: flex; align-items: center; justify-content: center; color: #c5a059; border-radius: 50%; text-decoration: none; transition: 0.3s;"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://wa.me/919471160966" style="width: 35px; height: 35px; border: 1px solid rgba(197, 160, 89, 0.4); display: flex; align-items: center; justify-content: center; color: #c5a059; border-radius: 50%; text-decoration: none; transition: 0.3s;"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#" style="width: 35px; height: 35px; border: 1px solid rgba(197, 160, 89, 0.4); display: flex; align-items: center; justify-content: center; color: #c5a059; border-radius: 50%; text-decoration: none; transition: 0.3s;"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #c5a059; margin-bottom: 25px;">Shop Collections</h3>
            <ul style="list-style: none; padding: 0; font-size: 13px;">
                <li style="margin-bottom: 12px;"><a href="{{ url('/jewellery') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Fine Jewellery</a></li>
                <li style="margin-bottom: 12px;"><a href="{{ url('/sarees') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Heritage Sarees</a></li>
                <li style="margin-bottom: 12px;"><a href="{{ url('/bridal-edit') }}" style="color: rgba(255,255,255,0.7); text-decoration: none;">Bridal Edit</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #c5a059; margin-bottom: 25px;">Contact Us</h3>
            <ul style="list-style: none; padding: 0; font-size: 13px; color: rgba(255,255,255,0.7);">
                <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <i class="fa-brands fa-whatsapp" style="color: #c5a059; font-size: 16px;"></i>
                    <span><strong>WhatsApp:</strong> <a href="https://wa.me/919471160966" style="color: inherit; text-decoration: none;">+91 - 9471160966</a></span>
                </li>
                <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <i class="fa-regular fa-envelope" style="color: #c5a059; font-size: 16px;"></i>
                    <span><strong>Email:</strong> <a href="mailto:support@trinaarifashions.com" style="color: inherit; text-decoration: none;">support@trinaarifashions.com</a></span>
                </li>
                <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <i class="fa-solid fa-location-dot" style="color: #c5a059; font-size: 16px;"></i>
                    <span><strong>Location:</strong> Dhanbad, India.</span>
                </li>
            </ul>
        </div>

        <div class="footer-col">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #c5a059; margin-bottom: 25px;">Join The Club</h3>
            <form action="{{ url('/newsletter-subscribe') }}" method="POST" style="display: flex; margin-top: 15px;">
                @csrf
                <input type="email" placeholder="Email Address" required style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 10px; color: #fff; flex: 1; outline: none; font-size: 13px;">
                <button type="submit" style="background: #c5a059; border: none; padding: 0 20px; color: #0b3d2e; font-weight: bold; cursor: pointer; font-size: 12px;">JOIN</button>
            </form>
        </div>
    </div>

    <div class="footer-bottom-fixed" style="background: rgba(0, 0, 0, 0.4); padding: 25px 0; border-top: 1px solid rgba(255, 255, 255, 0.1); width: 100%;">
        <div class="bottom-container" style="max-width: 1300px; margin: 0 auto; padding: 0 40px; display: flex !important; justify-content: space-between !important; align-items: center !important; flex-wrap: wrap;">
            
            <div class="copyright-text" style="flex: 1; min-width: 250px; text-align: left;">
                <p style="font-size: 12px; color: rgba(255, 255, 255, 0.4); margin: 0; letter-spacing: 0.5px;">
                    &copy; 2026 Trinaari Fashions. All Rights Reserved.
                </p>
            </div>

            <div class="payment-methods-wrapper" style="display: flex; align-items: center; gap: 15px; justify-content: flex-end; flex: 1; min-width: 280px;">
                <img src="https://img.icons8.com/color/48/phone-pe.png" alt="PhonePe" style="height: 22px; width: auto;">
                <img src="https://img.icons8.com/color/48/google-pay-india.png" alt="GPay" style="height: 22px; width: auto;">
                <img src="https://img.icons8.com/color/48/paytm.png" alt="Paytm" style="height: 22px; width: auto;">
                <img src="https://www.vectorlogo.zone/logos/upijs/upijs-icon.svg" alt="UPI" style="height: 18px; width: auto; filter: brightness(1.1);">
                <img src="https://img.icons8.com/color/48/rupay.png" alt="RuPay" style="height: 22px; width: auto;">
                <img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard" style="height: 22px; width: auto;">
                <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" style="height: 22px; width: auto;">
            </div>
        </div>
    </div>
</footer>

<style>
/* Mobile Responsive Fix */
@media (max-width: 768px) {
    .footer-bottom-fixed .bottom-container {
        flex-direction: column !important;
        text-align: center !important;
        gap: 20px !important;
    }
    .payment-methods-wrapper {
        justify-content: center !important;
        flex-wrap: wrap !important;
    }
}
</style>