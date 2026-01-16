<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="dashboard-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-tachometer-alt"></i> Tableau de bord Coach</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/sessions/create" class="btn-primary">
                <i class="fas fa-plus"></i> Créer une séance
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($sessions); ?></h3>
                    <p>Séances créées</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count(array_filter($sessions, fn($s) => $s['status'] === 'disponible')); ?></h3>
                    <p>Séances disponibles</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo count($reservations); ?></h3>
                    <p>Réservations</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <h3><?php 
                        $total = array_sum(array_column(array_filter($sessions, fn($s) => $s['participants_count'] > 0), 'price'));
                        echo number_format($total, 2); 
                    ?> MAD</h3>
                    <p>Revenus estimés</p>
                </div>
            </div>
        </div>
        
        <!-- Actions rapides -->
        <div class="quick-actions">
            <a href="<?php echo getenv('APP_URL'); ?>/coach/profile/edit" class="action-btn">
                <i class="fas fa-user-edit"></i>
                <span>Modifier mon profil</span>
            </a>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/sessions/create" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Créer une séance</span>
            </a>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/reservations" class="action-btn">
                <i class="fas fa-list"></i>
                <span>Voir les réservations</span>
            </a>
        </div>
        
        <!-- Mes séances -->
        <div class="dashboard-section">
            <h2><i class="fas fa-calendar-alt"></i> Mes Séances</h2>
            
            <?php if (!empty($sessions)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Date</th>
                                <th>Sport</th>
                                <th>Niveau</th>
                                <th>Prix</th>
                                <th>Participants</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($session['title']); ?></strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($session['session_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($session['sport_type']); ?></td>
                                    <td><?php echo htmlspecialchars($session['level']); ?></td>
                                    <td><?php echo number_format($session['price'], 2); ?> MAD</td>
                                    <td><?php echo $session['participants_count']; ?> / <?php echo $session['max_participants']; ?></td>
                                    <td>
                                        <?php if ($session['status'] === 'disponible'): ?>
                                            <span class="badge badge-success">Disponible</span>
                                        <?php elseif ($session['status'] === 'complet'): ?>
                                            <span class="badge badge-warning">Complet</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Annulé</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?php echo getenv('APP_URL'); ?>/sessions/<?php echo $session['id']; ?>" 
                                               class="btn-sm btn-primary" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo getenv('APP_URL'); ?>/coach/sessions/<?php echo $session['id']; ?>/edit" 
                                               class="btn-sm btn-secondary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" 
                                                  action="<?php echo getenv('APP_URL'); ?>/coach/sessions/<?php echo $session['id']; ?>/delete" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette séance ?');">
                                                <button type="submit" class="btn-sm btn-danger" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Aucune séance créée</h3>
                    <p>Commencez par créer votre première séance</p>
                    <a href="<?php echo getenv('APP_URL'); ?>/coach/sessions/create" class="btn-primary">
                        <i class="fas fa-plus"></i> Créer une séance
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Réservations récentes -->
        <div class="dashboard-section">
            <h2><i class="fas fa-clipboard-list"></i> Réservations Récentes</h2>
            
            <?php if (!empty($reservations)): ?>
                <div class="reservations-list">
                    <?php $recentReservations = array_slice($reservations, 0, 5); ?>
                    <?php foreach ($recentReservations as $reservation): ?>
                        <div class="reservation-item">
                            <div class="reservation-info">
                                <strong><?php echo htmlspecialchars($reservation['sportif_name']); ?></strong>
                                <p><?php echo htmlspecialchars($reservation['session_title']); ?></p>
                                <small><?php echo date('d/m/Y à H:i', strtotime($reservation['session_date'])); ?></small>
                            </div>
                            <div class="reservation-status">
                                <?php if ($reservation['status'] === 'confirmée'): ?>
                                    <span class="badge badge-success">Confirmée</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?php echo ucfirst($reservation['status']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <a href="<?php echo getenv('APP_URL'); ?>/coach/reservations" class="btn-secondary">
                    Voir toutes les réservations
                </a>
            <?php else: ?>
                <p class="no-reservations">Aucune réservation pour le moment</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>