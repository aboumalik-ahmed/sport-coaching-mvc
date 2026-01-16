<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="reservations-history-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-history"></i> Mes Réservations</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-primary">
                <i class="fas fa-plus"></i> Réserver une nouvelle séance
            </a>
        </div>
        
        <?php if (!empty($reservations)): ?>
            <!-- Statistiques rapides -->
            <div class="stats-mini">
                <div class="stat-mini-item">
                    <i class="fas fa-calendar-check"></i>
                    <span><?php echo count(array_filter($reservations, fn($r) => $r['status'] === 'confirmée')); ?> Confirmée(s)</span>
                </div>
                <div class="stat-mini-item">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo count(array_filter($reservations, fn($r) => $r['status'] === 'complétée')); ?> Complétée(s)</span>
                </div>
                <div class="stat-mini-item">
                    <i class="fas fa-times-circle"></i>
                    <span><?php echo count(array_filter($reservations, fn($r) => $r['status'] === 'annulée')); ?> Annulée(s)</span>
                </div>
            </div>
            
            <!-- Liste des réservations -->
            <div class="reservations-list">
                <?php foreach ($reservations as $reservation): ?>
                    <?php 
                    $isPast = strtotime($reservation['session_date']) < time();
                    $canCancel = !$isPast && $reservation['status'] === 'confirmée';
                    ?>
                    
                    <div class="reservation-card <?php echo $isPast ? 'past' : ''; ?>">
                        <div class="reservation-status">
                            <?php if ($reservation['status'] === 'confirmée'): ?>
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle"></i> Confirmée
                                </span>
                            <?php elseif ($reservation['status'] === 'complétée'): ?>
                                <span class="badge badge-info">
                                    <i class="fas fa-flag-checkered"></i> Complétée
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger">
                                    <i class="fas fa-times-circle"></i> Annulée
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="reservation-content">
                            <h3><?php echo htmlspecialchars($reservation['session_title']); ?></h3>
                            
                            <div class="reservation-details">
                                <p><i class="fas fa-user"></i> Coach: <?php echo htmlspecialchars($reservation['coach_name']); ?></p>
                                <p><i class="fas fa-dumbbell"></i> <?php echo htmlspecialchars($reservation['sport_type']); ?></p>
                                <p><i class="fas fa-calendar"></i> <?php echo date('d/m/Y à H:i', strtotime($reservation['session_date'])); ?></p>
                                <p><i class="fas fa-clock"></i> <?php echo $reservation['duration']; ?> minutes</p>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($reservation['location']); ?></p>
                                <p><i class="fas fa-signal"></i> Niveau: <?php echo htmlspecialchars($reservation['level']); ?></p>
                            </div>
                            
                            <?php if ($reservation['notes']): ?>
                                <div class="reservation-notes">
                                    <strong>Mes notes:</strong>
                                    <p><?php echo nl2br(htmlspecialchars($reservation['notes'])); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="reservation-footer">
                                <span class="reservation-price"><?php echo number_format($reservation['price'], 2); ?> MAD</span>
                                
                                <div class="reservation-actions">
                                    <a href="<?php echo getenv('APP_URL'); ?>/sessions/<?php echo $reservation['match_id'] ?? '#'; ?>" 
                                       class="btn-sm btn-primary">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                    
                                    <?php if ($canCancel): ?>
                                        <form method="POST" 
                                              action="<?php echo getenv('APP_URL'); ?>/reservations/<?php echo $reservation['id']; ?>/cancel" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                            <button type="submit" class="btn-sm btn-danger">
                                                <i class="fas fa-times"></i> Annuler
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3>Aucune réservation</h3>
                <p>Vous n'avez pas encore réservé de séance</p>
                <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-primary">
                    <i class="fas fa-search"></i> Découvrir les séances
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>