<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page">
    <div class="container">
        <div class="auth-container register-container">
            <div class="auth-header">
                <h1><i class="fas fa-user-plus"></i> Inscription</h1>
                <p>Créez votre compte pour commencer</p>
            </div>
            
            <form method="POST" action="<?php echo getenv('APP_URL'); ?>/register" class="auth-form" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <!-- Type d'utilisateur -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-user-tag"></i> Je suis
                    </label>
                    <div class="radio-group">
                        <label class="radio-card">
                            <input type="radio" name="user_type" value="sportif" checked onchange="toggleCoachFields()">
                            <div class="radio-content">
                                <i class="fas fa-running"></i>
                                <strong>Sportif</strong>
                                <small>Je cherche un coach</small>
                            </div>
                        </label>
                        
                        <label class="radio-card">
                            <input type="radio" name="user_type" value="coach" onchange="toggleCoachFields()">
                            <div class="radio-content">
                                <i class="fas fa-user-tie"></i>
                                <strong>Coach</strong>
                                <small>Je propose mes services</small>
                            </div>
                        </label>
                    </div>
                </div>
                
                <!-- Informations personnelles -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">Prénom *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               required
                               value="<?php echo isset($_SESSION['old']['first_name']) ? htmlspecialchars($_SESSION['old']['first_name']) : ''; ?>">
                        <?php if (isset($_SESSION['errors']['first_name'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['first_name'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Nom *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               required
                               value="<?php echo isset($_SESSION['old']['last_name']) ? htmlspecialchars($_SESSION['old']['last_name']) : ''; ?>">
                        <?php if (isset($_SESSION['errors']['last_name'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['last_name'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required
                           value="<?php echo isset($_SESSION['old']['email']) ? htmlspecialchars($_SESSION['old']['email']) : ''; ?>">
                    <?php if (isset($_SESSION['errors']['email'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['email'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="phone">Téléphone *</label>
                    <input type="tel" 
                           id="phone" 
                           name="phone" 
                           placeholder="+212 6 12 34 56 78"
                           required
                           value="<?php echo isset($_SESSION['old']['phone']) ? htmlspecialchars($_SESSION['old']['phone']) : ''; ?>">
                    <?php if (isset($_SESSION['errors']['phone'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['phone'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <!-- Champs spécifiques Coach (masqués par défaut) -->
                <div id="coachFields" style="display: none;">
                    <div class="form-group">
                        <label for="speciality">Spécialité *</label>
                        <input type="text" 
                               id="speciality" 
                               name="speciality" 
                               placeholder="Ex: Fitness, Yoga, Musculation..."
                               value="<?php echo isset($_SESSION['old']['speciality']) ? htmlspecialchars($_SESSION['old']['speciality']) : ''; ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="experience_years">Années d'expérience</label>
                            <input type="number" 
                                   id="experience_years" 
                                   name="experience_years" 
                                   min="0"
                                   value="<?php echo isset($_SESSION['old']['experience_years']) ? htmlspecialchars($_SESSION['old']['experience_years']) : '0'; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="hourly_rate">Tarif horaire (MAD)</label>
                            <input type="number" 
                                   id="hourly_rate" 
                                   name="hourly_rate" 
                                   min="0" 
                                   step="0.01"
                                   value="<?php echo isset($_SESSION['old']['hourly_rate']) ? htmlspecialchars($_SESSION['old']['hourly_rate']) : '0'; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Présentez-vous et décrivez vos services..."><?php echo isset($_SESSION['old']['description']) ? htmlspecialchars($_SESSION['old']['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="availability">Disponibilité</label>
                        <input type="text" 
                               id="availability" 
                               name="availability" 
                               placeholder="Ex: Lun-Ven 9h-18h"
                               value="<?php echo isset($_SESSION['old']['availability']) ? htmlspecialchars($_SESSION['old']['availability']) : ''; ?>">
                    </div>
                </div>
                
                <!-- Mot de passe -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Mot de passe *</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               minlength="6" 
                               required>
                        <small>Au moins 6 caractères</small>
                        <?php if (isset($_SESSION['errors']['password'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['password'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirm">Confirmer *</label>
                        <input type="password" 
                               id="password_confirm" 
                               name="password_confirm" 
                               minlength="6" 
                               required>
                        <?php if (isset($_SESSION['errors']['password_confirm'])): ?>
                            <small class="error"><?php echo $_SESSION['errors']['password_confirm'][0]; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary btn-large btn-block">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
                
                <p class="auth-link">
                    Vous avez déjà un compte ? 
                    <a href="<?php echo getenv('APP_URL'); ?>/login">Se connecter</a>
                </p>
            </form>
        </div>
    </div>
</section>

<script>
function toggleCoachFields() {
    const userType = document.querySelector('input[name="user_type"]:checked').value;
    const coachFields = document.getElementById('coachFields');
    const specialityField = document.getElementById('speciality');
    
    if (userType === 'coach') {
        coachFields.style.display = 'block';
        specialityField.setAttribute('required', 'required');
    } else {
        coachFields.style.display = 'none';
        specialityField.removeAttribute('required');
    }
}

// Validation du formulaire
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirm').value;
    
    if (password !== passwordConfirm) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas');
    }
});
</script>

<?php 
unset($_SESSION['errors']);
unset($_SESSION['old']);
require_once __DIR__ . '/../layouts/footer.php'; 
?>