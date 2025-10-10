<!DOCTYPE html> 
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inscription</title>
 <link rel="stylesheet" href="{{ asset('css/register.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Créer votre compte</h2>
      <p>Rejoignez-nous aujourd'hui</p>
    </div>

    {{-- Affichage des erreurs Laravel --}}
    @if ($errors->any())
    <div class="error-container">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}" id="registrationForm" novalidate>
      @csrf

      <div class="form-group">
        <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}" required autofocus />
      </div>

      <div class="form-group">
        <input type="email" name="email" placeholder="Adresse e-mail" value="{{ old('email') }}" required />
      </div>

      <div class="form-group password-field">
        <input type="password" name="password" id="password" placeholder="Mot de passe" required />
        <span class="password-toggle" onclick="togglePassword('password')" title="Afficher / masquer le mot de passe">👁️</span>
      </div>

      <div class="form-group password-field">
        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirmer le mot de passe" required />
        <span class="password-toggle" onclick="togglePassword('password_confirmation')" title="Afficher / masquer le mot de passe">👁️</span>
      </div>

      <button type="submit" class="submit-btn">S'inscrire</button>
    </form>

    <div class="divider">
      <span>ou</span>
    </div>

    <div class="login-link">
      Vous avez déjà un compte ? <a href="{{ route('login.form') }}">Se connecter</a>
    </div>
  </div>

  <script>
    // Fonction pour basculer la visibilité du mot de passe
    function togglePassword(inputId) {
      const input = document.getElementById(inputId);
      const toggle = input.nextElementSibling;
      if (input.type === 'password') {
        input.type = 'text';
        toggle.textContent = '🙈';
        toggle.style.color = '#28a745';
      } else {
        input.type = 'password';
        toggle.textContent = '👁️';
        toggle.style.color = '#757575';
      }
    }

    // Validation simple côté client pour mots de passe identiques
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('password_confirmation').value;
      if (password !== confirmPassword) {
        e.preventDefault();
        alert('Les mots de passe ne correspondent pas.');
      }
    });
  </script>
</body>
</html>
