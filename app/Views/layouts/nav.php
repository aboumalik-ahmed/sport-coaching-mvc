<nav class="navbar">
    <div class="container">
        <div class="nav-brand">
            <a href="<?php echo getenv('APP_URL'); ?>">
                <i class="fas fa-dumbbell"></i>
                <span>Sport & Coaching</span>
            </a>
        </div>
        
        <button class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <ul class="nav-menu" id="navMenu">
            <li><a href="<?php echo getenv('APP_URL'); ?>">Accueil</a></li>
            <li><a href="<?php echo getenv('APP_URL'); ?>/coaches">Nos Coachs</a></li>
            <li><a href="<?php echo getenv('APP_URL'); ?>/sessions">Séances</a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                
                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'coach'): ?>
                    <li><a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard">Dashboard</a></li>
                    <li><a href="<?php echo getenv('APP_URL'); ?>/coach/sessions/create">Créer une séance</a></li>
                <?php else: ?>
                    <li><a href="<?php echo getenv('APP_URL'); ?>/reservations/history">Mes Réservations</a></li>
                <?php endif; ?>
                
                <li class="nav-user">
                    <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </li>
                <li><a href="<?php echo getenv('APP_URL'); ?>/logout" class="btn-logout">Déconnexion</a></li>
                
            <?php else: ?>
                <li><a href="<?php echo getenv('APP_URL'); ?>/login" class="btn-secondary">Connexion</a></li>
                <li><a href="<?php echo getenv('APP_URL'); ?>/register" class="btn-primary">Inscription</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>