<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="reservation-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-check-circle"></i> Réserver une séance</h1>
        </div>
        
        <div class="reservation-container">
            <!-- Résumé de la séance -->
            <div class="session-summary">
                <h3>Récapitulatif de la séance</h3>
                
                <div class="summary-item">
                    <strong>Séance:</strong>
                    <span><?php echo htmlspecialchars($session['title']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Coach:</strong>
                    <span><?php echo htmlspecialchars($session['coach_name']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Type:</strong>
                    <span><?php echo htmlspecialchars($session['sport_type']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Niveau:</strong>
                    <span><?php echo htmlspecialchars($session['level']); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Date:</strong>
                    <span><?php echo date('d/m/Y à H:i', strtotime($session['session_date'])); ?></span>
                </div>
                
                <div class="summary-item">
                    <strong>Durée:</strong>
                    <span><?php echo $session['duration']; ?> minutes</span>
                </div>
                
                <div class="summary-item">
                    <strong>Lieu:</strong>
                    <span><?php echo htmlspecialchars($session['location']); ?></span>
                </div>
                
                <div class="summary-item highlight">
                    <strong>Prix:</strong>
                    <span class="price"><?php echo number_format($session['price'], 2); ?> MAD</span>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <?php echo $session['places_remaining']; ?> place(s) restante(s)
                </div>
            </div>
            
            <!-- Formulaire de réservation -->
            <div class="reservation-form">
                <h3>Confirmer ma réservation</h3>
                
                <form method="POST" action="<?php echo getenv('APP_URL'); ?>/reservations">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="session_id" value="<?php echo $session['id']; ?>">
                    
                    <div class="form-group">
                        <label for="notes">Notes (optionnel)</label>
                        <textarea id="notes" 
                                  name="notes" 
                                  rows="4" 
                                  placeholder="Informations complémentaires, objectifs, questions..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention:</strong> En confirmant votre réservation, vous vous engagez à participer à cette séance. 
                        En cas d'annulation, merci de prévenir le coach au plus tôt.
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary btn-large btn-block">
                            <i class="fas fa-check"></i> Confirmer la réservation
                        </button>
                        <a href="<?php echo getenv('APP_URL'); ?>/sessions/<?php echo $session['id']; ?>" 
                           class="btn-secondary btn-large btn-block">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>