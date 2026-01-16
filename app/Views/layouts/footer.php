</main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-dumbbell"></i> Sport & Coaching</h3>
                    <p>Votre plateforme de mise en relation avec des coachs sportifs professionnels</p>
                </div>
                
                <div class="footer-section">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="<?php echo getenv('APP_URL'); ?>">Accueil</a></li>
                        <li><a href="<?php echo getenv('APP_URL'); ?>/coaches">Nos Coachs</a></li>
                        <li><a href="<?php echo getenv('APP_URL'); ?>/sessions">Séances</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> contact@sportcoaching.ma</p>
                    <p><i class="fas fa-phone"></i> +212 6 12 34 56 78</p>
                    <p><i class="fas fa-map-marker-alt"></i> Casablanca, Maroc</p>
                </div>
                
                <div class="footer-section">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Sport & Coaching. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="<?php echo getenv('APP_URL'); ?>/public/js/app.js"></script>
</body>
</html>