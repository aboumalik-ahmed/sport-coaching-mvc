<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="edit-profile-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-user-edit"></i> Modifier mon profil</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <div class="form-container">
            <form method="POST" action="<?php echo getenv('APP_URL'); ?>/coach/profile/update" class="profile-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <h3>Informations personnelles</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">Prénom *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               value="<?php echo htmlspecialchars($coach['first_name']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Nom *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               value="<?php echo htmlspecialchars($coach['last_name']); ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Téléphone *</label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           value="<?php echo htmlspecialchars($coach['phone']); ?>" 
                           required>
                </div>
                
                <h3>Informations professionnelles</h3>
                
                <div class="form-group">
                    <label for="speciality">Spécialité *</label>
                    <input type="text" 
                           id="speciality" 
                           name="speciality" 
                           value="<?php echo htmlspecialchars($coach['speciality']); ?>" 
                           required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="experience_years">Années d'expérience</label>
                        <input type="number" 
                               id="experience_years" 
                               name="experience_years" 
                               value="<?php echo $coach['experience_years']; ?>" 
                               min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="hourly_rate">Tarif horaire (MAD)</label>
                        <input type="number" 
                               id="hourly_rate" 
                               name="hourly_rate" 
                               value="<?php echo $coach['hourly_rate']; ?>" 
                               min="0" 
                               step="0.01">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="5"><?php echo htmlspecialchars($coach['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="availability">Disponibilité</label>
                    <input type="text" 
                           id="availability" 
                           name="availability" 
                           value="<?php echo htmlspecialchars($coach['availability']); ?>" 
                           placeholder="Ex: Lun-Ven 9h-18h">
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