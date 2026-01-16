<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="coach-profile-page">
    <div class="container">
        <a href="<?php echo getenv('APP_URL'); ?>/coaches" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
        
        <div class="profile-header">
            <div class="profile-avatar-large">
                <i class="fas fa-user-circle"></i>
            </div>
            
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($coach['first_name'] . ' ' . $coach['last_name']); ?></h1>
                <p class="profile-speciality">
                    <i class="fas fa-dumbbell"></i> <?php echo htmlspecialchars($coach['speciality']); ?>
                </p>
                
                <div class="profile-meta">
                    <?php if ($coach['experience_years']): ?>
                        <span><i class="fas fa-certificate"></i> <?php echo $coach['experience_years']; ?> ans d'expérience</span>
                    <?php endif; ?>
                    
                    <?php if ($coach['hourly_rate']): ?>
                        <span><i class="fas fa-tag"></i> <?php echo number_format($coach['hourly_rate'], 2); ?> MAD/h</span>
                    <?php endif; ?>
                    
                    <?php if ($coach['availability']): ?>
                        <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($coach['availability']); ?></span>
                    <?php endif; ?>
                </div>
                
                <?php if ($coach['description']): ?>
                    <div class="profile-description">
                        <h3>À propos</h3>
                        <p><?php echo nl2br(htmlspecialchars($coach['description'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="profile-contact">
                    <a href="mailto:<?php echo htmlspecialchars($coach['email']); ?>" class="btn-secondary">
                        <i class="fas fa-envelope"></i> Contacter
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Sessions du coach -->
        <div class="coach-sessions">
            <h2><i class="fas fa-calendar-alt"></i> Séances proposées</h2>
            
            <?php if (!empty($sessions)): ?>
                <div class="sessions-grid">
                    <?php foreach ($sessions as $session): ?>
                        <?php if ($session['status'] === 'disponible' && strtotime($session['session_date']) > time()): ?>
                            <div class="session-card">
                                <div class="session-header">
                                    <h3><?php echo htmlspecialchars($session['title']); ?></h3>
                                    <span class="session-type"><?php echo htmlspecialchars($session['sport_type']); ?></span>
                                </div>
                                
                                <div class="session-details">
                                    <p><i class="fas fa-calendar"></i> <?php echo date('d/m/Y à H:i', strtotime($session['session_date'])); ?></p>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($session['location']); ?></p>
                                    <p><i class="fas fa-clock"></i> <?php echo $session['duration']; ?> minutes</p>
                                    <p><i class="fas fa-signal"></i> Niveau: <?php echo htmlspecialchars($session['level']); ?></p>
                                </div>
                                
                                <div class="session-footer">
                                    <span class="session-price"><?php echo number_format($session['price'], 2); ?> MAD</span>
                                    <a href="<?php echo getenv('APP_URL'); ?>/sessions/<?php echo $session['id']; ?>" 
                                       class="btn-primary">
                                        Voir détails
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-sessions">Ce coach n'a pas encore de séances disponibles</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>