<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="create-session-page">
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Créer une nouvelle séance</h1>
            <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <div class="form-container">
            <form method="POST" 
                  action="<?php echo getenv('APP_URL'); ?>/coach/sessions/store" 
                  class="session-form"
                  id="sessionForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <h3>Informations générales</h3>
                
                <div class="form-group">
                    <label for="title">Titre de la séance *</label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           placeholder="Ex: Séance de Fitness intensif"
                           required
                           value="<?php echo isset($_SESSION['old']['title']) ? htmlspecialchars($_SESSION['old']['title']) : ''; ?>">
                    <?php if (isset($_SESSION['errors']['title'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['title'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Décrivez le contenu de la séance, les objectifs, le matériel nécessaire..."><?php echo isset($_SESSION['old']['description']) ? htmlspecialchars($_SESSION['old']['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sport_type">Type de sport *</label>
                        <select id="sport_type" name="sport_type" required>
                            <option value="">-- Choisir --</option>
                            <option value="Fitness" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Fitness') ? 'selected' : ''; ?>>Fitness</option>
                            <option value="Yoga" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Yoga') ? 'selected' : ''; ?>>Yoga</option>
                            <option value="Musculation" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Musculation') ? 'selected' : ''; ?>>Musculation</option>
                            <option value="Cardio" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Cardio') ? 'selected' : ''; ?>>Cardio</option>
                            <option value="Pilates" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Pilates') ? 'selected' : ''; ?>>Pilates</option>
                            <option value="CrossFit" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'CrossFit') ? 'selected' : ''; ?>>CrossFit</option>
                            <option value="Boxing" <?php echo (isset($_SESSION['old']['sport_type']) && $_SESSION['old']['sport_type'] === 'Boxing') ? 'selected' : ''; ?>>Boxing</option>
                        </select>
                        <?php if (isset($_SESSION['errors']['sport_type'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['sport_type'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="level">Niveau *</label>
                        <select id="level" name="level" required>
                            <option value="">-- Choisir --</option>
                            <option value="débutant" <?php echo (isset($_SESSION['old']['level']) && $_SESSION['old']['level'] === 'débutant') ? 'selected' : ''; ?>>Débutant</option>
                            <option value="intermédiaire" <?php echo (isset($_SESSION['old']['level']) && $_SESSION['old']['level'] === 'intermédiaire') ? 'selected' : ''; ?>>Intermédiaire</option>
                            <option value="avancé" <?php echo (isset($_SESSION['old']['level']) && $_SESSION['old']['level'] === 'avancé') ? 'selected' : ''; ?>>Avancé</option>
                        </select>
                        <?php if (isset($_SESSION['errors']['level'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['level'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h3>Détails de la séance</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="session_date">Date et heure *</label>
                        <input type="datetime-local" 
                               id="session_date" 
                               name="session_date" 
                               min="<?php echo date('Y-m-d\TH:i'); ?>"
                               required
                               value="<?php echo isset($_SESSION['old']['session_date']) ? $_SESSION['old']['session_date'] : ''; ?>">
                        <?php if (isset($_SESSION['errors']['session_date'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['session_date'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="duration">Durée (minutes) *</label>
                        <input type="number" 
                               id="duration" 
                               name="duration" 
                               min="15" 
                               max="240" 
                               step="15"
                               placeholder="60"
                               required
                               value="<?php echo isset($_SESSION['old']['duration']) ? $_SESSION['old']['duration'] : '60'; ?>">
                        <?php if (isset($_SESSION['errors']['duration'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['duration'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="location">Lieu *</label>
                    <input type="text" 
                           id="location" 
                           name="location" 
                           placeholder="Ex: Salle City Gym, Casablanca"
                           required
                           value="<?php echo isset($_SESSION['old']['location']) ? htmlspecialchars($_SESSION['old']['location']) : ''; ?>">
                    <?php if (isset($_SESSION['errors']['location'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['location'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <h3>Tarification et participants</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Prix (MAD) *</label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               min="0" 
                               step="0.01"
                               placeholder="150.00"
                               required
                               value="<?php echo isset($_SESSION['old']['price']) ? $_SESSION['old']['price'] : ''; ?>">
                        <?php if (isset($_SESSION['errors']['price'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['price'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="max_participants">Nombre maximum de participants *</label>
                        <input type="number" 
                               id="max_participants" 
                               name="max_participants" 
                               min="1" 
                               max="50"
                               placeholder="10"
                               required
                               value="<?php echo isset($_SESSION['old']['max_participants']) ? $_SESSION['old']['max_participants'] : '1'; ?>">
                        <?php if (isset($_SESSION['errors']['max_participants'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['max_participants'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary btn-large">
                        <i class="fas fa-check"></i> Créer la séance
                    </button>
                    <a href="<?php echo getenv('APP_URL'); ?>/coach/dashboard" class="btn-secondary btn-large">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
// Validation du formulaire
document.getElementById('sessionForm').addEventListener('submit', function(e) {
    const sessionDate = new Date(document.getElementById('session_date').value);
    const now = new Date();
    
    if (sessionDate < now) {
        e.preventDefault();
        alert('La date de la séance doit être dans le futur');
    }
});
</script>

<?php 
unset($_SESSION['errors']);
unset($_SESSION['old']);
require_once __DIR__ . '/../layouts/footer.php'; 
?>