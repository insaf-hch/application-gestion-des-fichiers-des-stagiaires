<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
</head>
<body>

    <div class="pdf-background">
        <div class="pdf-icon">📄</div>
        <div class="pdf-icon">📋</div>
        <div class="pdf-icon">📑</div>
        <div class="pdf-icon">📄</div>
    </div>

    <div class="login-container">
        <div class="logo">
            <div class="logo-icon">📁</div>
            <h1>Connectez-vous</h1>
        </div>

        {{-- Message d’erreur global --}}
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <form id="loginForm">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="votre.email@exemple.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="password-input-container">
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <span id="eyeIcon">👁️</span>
                    </button>
                </div>
            </div>

            <div class="forgot-password">
                <a href="#" onclick="showAlert('Redirection vers la récupération de mot de passe')">Mot de passe oublié ? </a><br>
            </div><br>

            <button type="submit" class="login-btn">Se connecter</button>
        </form>

        
        <div class="divider">
            <span>ou</span>
        </div>

        <div class="register-link">
            Vous n'avez pas de compte ? <br>
            <a href="{{ route('register.form') }}">Créer un compte</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.toggle-password');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }
    </script>
    

</body>
</html>
