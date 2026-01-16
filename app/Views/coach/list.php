<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="coaches-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Nos Coachs Professionnels</h1>
            <p>Trouvez le coach qui correspond à vos objectifs</p>
        </div>
        
        <?php if (!empty($coaches)): ?>
            <div class="coaches-grid">
                <?php foreach ($coaches as $coach): ?>
                    <div class="coach-card">
                        <div class="coach-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        
                        <div class="coach-info">
                            <h3><?php echo htmlspecialchars($coach['first_name'] . ' ' . $coach['last_name']); ?></h3>
                            
                            <div class="coach-speciality">
                                <i class="fas fa-dumbbell"></i>
                                <span><?php echo htmlspecialchars($coach['speciality']); ?></span>
                            </div>
                            
                            <?php if ($coach['experience_years']): ?>
                                <div class="coach-experience">
                                    <i class="fas fa-certificate"></i>
                                    <span><?php echo $coach['experience_years']; ?> ans d'expérience</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($coach['hourly_rate']): ?>
                                <div class="coach-rate">
                                    <i class="fas fa-tag"></i>
                                    <span><?php echo number_format($coach['hourly_rate'], 2); ?> MAD/h</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($coach['description']): ?>
                                <p class="coach-description">
                                    <?php echo htmlspecialchars(substr($coach['description'], 0, 100)); ?>
                                    <?php if (strlen($coach['description']) > 100): ?>...<?php endif; ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="coach-stats">
                                <span><i class="fas fa-calendar-check"></i> <?php echo $coach['sessions_count']; ?> séances</span>
                            </div>
                        </div>
                        
                        <div class="coach-actions">
                            <a href="<?php echo getenv('APP_URL'); ?>/coaches/<?php echo $coach['coach_id']; ?>" 
                               class="btn-primary btn-block">
                                <i class="fas fa-eye"></i> Voir le profil
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h3>Aucun coach disponible</h3>
                <p>Revenez plus tard pour découvrir nos coachs</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>