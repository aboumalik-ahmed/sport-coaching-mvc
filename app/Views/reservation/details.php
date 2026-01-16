<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="reservation-detail-page">
    <div class="container">
        <a href="<?php echo getenv('APP_URL'); ?>/reservations/history" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour à mes réservations
        </a>
        
        <div class="detail-card">
            <div class="detail-header">
                <h1><i class="fas fa-ticket-alt"></i> Détails de la réservation</h1>
                <?php if ($reservation['status'] === 'confirmée'): ?>
                    <span class="badge badge-success">Confirmée</span>
                <?php elseif ($reservation['status'] === 'complétée'): ?>
                    <span class="badge badge-info">Complétée</span>
                <?php else: ?>
                    <span class="badge badge-danger">Annulée</span>
                <?php endif; ?>
            </div>
            
            <div class="detail-body">
                <h3>Informations de la séance</h3>
                
                <div class="info-grid">
                    <div class="info-item">
                        <i class="fas fa-dumbbell"></i>
                        <div>
                            <strong>Séance</strong>
                            <p><?php echo htmlspecialchars($reservation['session_title']); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Date et heure</strong>
                            <p><?php echo date('d/m/Y à H:i', strtotime($reservation['session_date'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Lieu</strong>
                            <p><?php echo htmlspecialchars($reservation['location']); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-tag"></i>
                        <div>
                            <strong>Type de sport</strong>
                            <p><?php echo htmlspecialchars($reservation['sport_type']); ?></p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Réservée le</strong>
                            <p><?php echo date('d/m/Y à H:i', strtotime($reservation['reservation_date'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <?php if ($reservation['notes']): ?>
                    <div class="notes-section">
                        <h3>Mes notes</h3>
                        <p><?php echo nl2br(htmlspecialchars($reservation['notes'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>