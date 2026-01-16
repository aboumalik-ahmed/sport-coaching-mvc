<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
                <p>Connectez-vous pour accéder à votre compte</p>
            </div>
            
            <form method="POST" action="<?php echo getenv('APP_URL'); ?>/login" class="auth-form" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           autofocus
                           value="<?php echo isset($_SESSION['old']['email']) ? htmlspecialchars($_SESSION['old']['email']) : ''; ?>">
                    <?php if (isset($_SESSION['errors']['email'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['email'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required>
                    <?php if (isset($_SESSION['errors']['password'])): ?>
                        <small class="error"><?php echo $_SESSION['errors']['password'][0]; ?></small>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn-primary btn-large btn-block">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                
                <p class="auth-link">
                    Pas encore de compte ? 
                    <a href="<?php echo getenv('APP_URL'); ?>/register">S'inscrire</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php 
unset($_SESSION['errors']);
unset($_SESSION['old']);
require_once __DIR__ . '/../layouts/footer.php'; 
?>