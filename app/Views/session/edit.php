<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="edit-session-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-edit"></i> Modifier la séance</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <div class="form-container">
            <form method="POST" 
                  action="<?php echo getenv('APP_URL'); ?>/coach/sessions/<?php echo $session['id']; ?>/update" 
                  class="session-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <h3>Informations générales</h3>
                
                <div class="form-group">
                    <label for="title">Titre de la séance *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="<?php echo htmlspecialchars($session['title']); ?>"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"><?php echo htmlspecialchars($session['description']); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sport_type">Type de sport *</label>
                        <select id="sport_type" name="sport_type" required>
                            <option value="Fitness" <?php echo $session['sport_type'] === 'Fitness' ? 'selected' : ''; ?>>Fitness</option>
                            <option value="Yoga" <?php echo $session['sport_type'] === 'Yoga' ? 'selected' : ''; ?>>Yoga</option>
                            <option value="Musculation" <?php echo $session['sport_type'] === 'Musculation' ? 'selected' : ''; ?>>Musculation</option>
                            <option value="Cardio" <?php echo $session['sport_type'] === 'Cardio' ? 'selected' : ''; ?>>Cardio</option>
                            <option value="Pilates" <?php echo $session['sport_type'] === 'Pilates' ? 'selected' : ''; ?>>Pilates</option>
                            <option value="CrossFit" <?php echo $session['sport_type'] === 'CrossFit' ? 'selected' : ''; ?>>CrossFit</option>
                            <option value="Boxing" <?php echo $session['sport_type'] === 'Boxing' ? 'selected' : ''; ?>>Boxing</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="level">Niveau *</label>
                        <select id="level" name="level" required>
                            <option value="débutant" <?php echo $session['level'] === 'débutant' ? 'selected' : ''; ?>>Débutant</option>
                            <option value="intermédiaire" <?php echo $session['level'] === 'intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                            <option value="avancé" <?php echo $session['level'] === 'avancé' ? 'selected' : ''; ?>>Avancé</option>
                        </select>
                    </div>
                </div>
                
                <h3>Détails de la séance</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="session_date">Date et heure *</label>
                        <input type="datetime-local" 
                               id="session_date" 
                               name="session_date" 
                               value="<?php echo date('Y-m-d\TH:i', strtotime($session['session_date'])); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="duration">Durée (minutes) *</label>
                        <input type="number" 
                               id="duration" 
                               name="duration" 
                               value="<?php echo $session['duration']; ?>"
                               min="15" 
                               max="240" 
                               step="15"
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="location">Lieu *</label>
                    <input type="text" 
                           id="location" 
                           name="location" 
                           value="<?php echo htmlspecialchars($session['location']); ?>"
                           required>
                </div>
                
                <h3>Tarification et participants</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix (MAD) *</label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               value="<?php echo $session['price']; ?>"
                               min="0" 
                               step="0.01"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="max_participants">Nombre maximum de participants *</label>
                        <input type="number" 
                               id="max_participants" 
                               name="max_participants" 
                               value="<?php echo $session['max_participants']; ?>"
                               min="1" 
                               max="50"
                               required>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary btn-large">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary btn-large">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>