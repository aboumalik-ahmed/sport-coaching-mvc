<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="session-details-page">
    <div class="container">
        <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour aux séances
        </a>
        
        <div class="session-detail-card">
            <div class="session-detail-header">
                <div class="session-title-section">
                    <h1><?php echo htmlspecialchars($session['title']); ?></h1>
                    <div class="session-badges">
                        <span class="badge badge-primary"><?php echo htmlspecialchars($session['sport_type']); ?></span>
                        <span class="badge badge-secondary"><?php echo htmlspecialchars($session['level']); ?></span>
                        <?php if ($session['status'] === 'complet'): ?>
                            <span class="badge badge-danger">Complet</span>
                        <?php else: ?>
                            <span class="badge badge-success">Disponible</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="session-price-section">
                    <span class="price-label">Prix</span>
                    <span class="price-value"><?php echo number_format($session['price'], 2); ?> MAD</span>
                </div>
            </div>
            
            <div class="session-detail-body">
                <!-- Coach Info -->
                <div class="coach-mini-profile">
                    <div class="coach-avatar-mini">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="coach-mini-info">
                        <strong>Coach: <?php echo htmlspecialchars($session['coach_name']); ?></strong>
                        <p><i class="fas fa-dumbbell"></i> <?php echo htmlspecialchars($session['coach_speciality']); ?></p>
                    </div>
                    <a href="<?php echo getenv('APP_URL'); ?>/coaches/<?php echo $session['id']; ?>" class="btn-secondary btn-sm">
                        Voir le profil
                    </a>
                </div>
                
                <!-- Description -->
                <?php if ($session['description']): ?>
                    <div class="session-description">
                        <h3><i class="fas fa-info-circle"></i> Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($session['description'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <!-- Détails -->
                <div class="session-info-grid">
                    <div class="info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Date et heure</strong>
                            <p><?php echo date('d/m/Y à H:i', strtotime($session['session_date'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Durée</strong>
                            <p><?php echo $session['duration']; ?> minutes</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Lieu</strong>
                            <p><?php echo htmlspecialchars($session['location']); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-signal"></i>
                        <div>
                            <strong>Niveau</strong>
                            <p><?php echo htmlspecialchars($session['level']); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-users"></i>
                        <div>
                            <strong>Participants</strong>
                            <p><?php echo $session['participants_count']; ?> / <?php echo $session['max_participants']; ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-chair"></i>
                        <div>
                            <strong>Places restantes</strong>
                            <p><?php echo $session['places_remaining']; ?> place(s)</p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="session-actions">
                    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'sportif'): ?>
                        <?php if ($session['places_remaining'] > 0 && $session['status'] === 'disponible'): ?>
                            <a href="<?php echo getenv('APP_URL'); ?>/reservations/<?php echo $session['id']; ?>/book" 
                               class="btn-primary btn-large">
                                <i class="fas fa-check-circle"></i> Réserver cette séance
                            </a>
                        <?php else: ?>
                            <button class="btn-disabled btn-large" disabled>
                                <i class="fas fa-ban"></i> Séance complète
                            </button>
                        <?php endif; ?>
                    <?php elseif (!isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo getenv('APP_URL'); ?>/login" class="btn-primary btn-large">
                            <i class="fas fa-sign-in-alt"></i> Connectez-vous pour réserver
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>