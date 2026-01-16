<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="reservations-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-clipboard-list"></i> Mes Réservations</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <?php if (!empty($reservations)): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sportif</th>
                            <th>Contact</th>
                            <th>Séance</th>
                            <th>Date de la séance</th>
                            <th>Réservé le</th>
                            <th>Statut</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($reservation['sportif_name']); ?></strong></td>
                                <td>
                                    <small>
                                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($reservation['sportif_email']); ?><br>
                                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($reservation['sportif_phone']); ?>
                                    </small>
                                </td>
                                <td><?php echo htmlspecialchars($reservation['session_title']); ?></td>
                                <td><?php echo date('d/m/Y à H:i', strtotime($reservation['session_date'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['reservation_date'])); ?></td>
                                <td>
                                    <?php if ($reservation['status'] === 'confirmée'): ?>
                                        <span class="badge badge-success">Confirmée</span>
                                    <?php elseif ($reservation['status'] === 'annulée'): ?>
                                        <span class="badge badge-danger">Annulée</span>
                                    <?php else: ?>
                                        <span class="badge badge-info"><?php echo ucfirst($reservation['status']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($reservation['notes']): ?>
                                        <small><?php echo htmlspecialchars($reservation['notes']); ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">-</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-clipboard"></i>
                <h3>Aucune réservation</h3>
                <p>Les réservations apparaîtront ici lorsque des sportifs réserveront vos séances</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>