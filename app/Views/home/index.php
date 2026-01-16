<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Trouvez votre coach sportif idéal</h1>
            <p>Atteignez vos objectifs avec l'accompagnement de professionnels certifiés</p>
            <div class="hero-buttons">
                <a href="<?php echo getenv('APP_URL'); ?>/coaches" class="btn-primary btn-large">
                    <i class="fas fa-search"></i> Trouver un coach
                </a>
                <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-secondary btn-large">
                    <i class="fas fa-calendar"></i> Voir les séances
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="features">
    <div class="container">
        <h2>Pourquoi nous choisir ?</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>Coachs certifiés</h3>
                <p>Tous nos coachs sont des professionnels qualifiés et expérimentés</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Réservation simple</h3>
                <p>Réservez vos séances en quelques clics, où et quand vous voulez</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Suivez vos progrès</h3>
                <p>Consultez l'historique de vos séances et suivez votre évolution</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Paiement sécurisé</h3>
                <p>Transactions 100% sécurisées pour votre tranquillité d'esprit</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>50+</h3>
                <p>Coachs professionnels</p>
            </div>
            
            <div class="stat-item">
                <i class="fas fa-calendar-alt"></i>
                <h3>1000+</h3>
                <p>Séances réalisées</p>
            </div>
            
            <div class="stat-item">
                <i class="fas fa-smile"></i>
                <h3>95%</h3>
                <p>Clients satisfaits</p>
            </div>
            
            <div class="stat-item">
                <i class="fas fa-trophy"></i>
                <h3>200+</h3>
                <p>Objectifs atteints</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Prêt à commencer ?</h2>
        <p>Rejoignez notre communauté et commencez votre transformation dès aujourd'hui</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="<?php echo getenv('APP_URL'); ?>/register" class="btn-primary btn-large">
                S'inscrire gratuitement
            </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>