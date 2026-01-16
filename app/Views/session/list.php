<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="sessions-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-calendar-alt"></i> Séances Disponibles</h1>
            <p>Trouvez la séance qui correspond à vos besoins</p>
        </div>
        
        <!-- Filtres -->
        <div class="filters-section">
            <h3><i class="fas fa-filter"></i> Filtrer les séances</h3>
            
            <form method="GET" action="<?php echo getenv('APP_URL'); ?>/sessions" class="filters-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="sport_type">Type de sport</label>
                        <select name="sport_type" id="sport_type">
                            <option value="">Tous les sports</option>
                            <option value="Fitness" <?php echo (isset($filters['sport_type']) && $filters['sport_type'] === 'Fitness') ? 'selected' : ''; ?>>Fitness</option>
                            <option value="Yoga" <?php echo (isset($filters['sport_type']) && $filters['sport_type'] === 'Yoga') ? 'selected' : ''; ?>>Yoga</option>
                            <option value="Musculation" <?php echo (isset($filters['sport_type']) && $filters['sport_type'] === 'Musculation') ? 'selected' : ''; ?>>Musculation</option>
                            <option value="Cardio" <?php echo (isset($filters['sport_type']) && $filters['sport_type'] === 'Cardio') ? 'selected' : ''; ?>>Cardio</option>
                            <option value="Pilates" <?php echo (isset($filters['sport_type']) && $filters['sport_type'] === 'Pilates') ? 'selected' : ''; ?>>Pilates</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="level">Niveau</label>
                        <select name="level" id="level">
                            <option value="">Tous les niveaux</option>
                            <option value="débutant" <?php echo (isset($filters['level']) && $filters['level'] === 'débutant') ? 'selected' : ''; ?>>Débutant</option>
                            <option value="intermédiaire" <?php echo (isset($filters['level']) && $filters['level'] === 'intermédiaire') ? 'selected' : ''; ?>>Intermédiaire</option>
                            <option value="avancé" <?php echo (isset($filters['level']) && $filters['level'] === 'avancé') ? 'selected' : ''; ?>>Avancé</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="coach">Coach</label>
                        <select name="coach" id="coach">
                            <option value="">Tous les coachs</option>
                            <?php foreach ($coaches as $coach): ?>
                                <option value="<?php echo $coach['user_id']; ?>" 
                                        <?php echo (isset($filters['coach_id']) && $filters['coach_id'] == $coach['user_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($coach['first_name'] . ' ' . $coach['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                        <?php if (!empty($filters)): ?>
                            <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-secondary">
                                <i class="fas fa-times"></i> Réinitialiser
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Liste des séances -->
        <?php if (!empty($sessions)): ?>
            <p class="results-count"><?php echo count($sessions); ?> séance(s) trouvée(s)</p>
            
            <div class="sessions-grid">
                <?php foreach ($sessions as $session): ?>
                    <div class="session-card">
                        <div class="session-badge">
                            <span class="badge badge-info"><?php echo htmlspecialchars($session['sport_type']); ?></span>
                        </div>
                        
                        <div class="session-header">
                            <h3><?php echo htmlspecialchars($session['title']); ?></h3>
                            <p class="session-coach">
                                <i class="fas fa-user"></i> 
                                <?php echo htmlspecialchars($session['coach_name']); ?>
                            </p>
                        </div>
                        
                        <div class="session-details">
                            <p><i class="fas fa-calendar"></i> <?php echo date('d/m/Y à H:i', strtotime($session['session_date'])); ?></p>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($session['location']); ?></p>
                            <p><i class="fas fa-clock"></i> <?php echo $session['duration']; ?> minutes</p>
                            <p><i class="fas fa-signal"></i> <?php echo htmlspecialchars($session['level']); ?></p>
                            <p><i class="fas fa-users"></i> <?php echo $session['places_remaining']; ?> place(s) restante(s)</p>
                        </div>
                        
                        <?php if ($session['description']): ?>
                            <p class="session-description">
                                <?php echo htmlspecialchars(substr($session['description'], 0, 100)); ?>
                                <?php if (strlen($session['description']) > 100): ?>...<?php endif; ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="session-footer">
                            <span class="session-price"><?php echo number_format($session['price'], 2); ?> MAD</span>
                            <a href="<?php echo getenv('APP_URL'); ?>/sessions/<?php echo $session['id']; ?>" 
                               class="btn-primary">
                                Voir détails
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3>Aucune séance trouvée</h3>
                <p>Essayez de modifier vos critères de recherche</p>
                <?php if (!empty($filters)): ?>
                    <a href="<?php echo getenv('APP_URL'); ?>/sessions" class="btn-secondary">
                        Voir toutes les séances
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>