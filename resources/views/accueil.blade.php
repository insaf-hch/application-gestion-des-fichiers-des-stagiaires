<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCP - Gestion Documentaire des Stagiaires</title>
     <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
</head>
<body>
 <header class="header">
        <div class="header-content">
            <div class="logo-container">
                <div class="logo">
                    <!-- Image du logo OCP -->
                    <img src="{{ asset('images/logo-ocp.png') }}" alt="Logo OCP" style="width: 60px; height: 60px; border-radius: 50%;">
                </div>
                <div class="company-name">OCP</div>
            </div>
            <div class="auth-buttons">
                <!-- Liens vers les pages de connexion et inscription -->
                <a href="{{ route('login') }}" class="btn btn-login">Se connecter</a>
                <a href="{{ route('register') }}" class="btn btn-register">S'inscrire</a>

            </div>
        </div>
    </header>

    <main class="main-content">
        <section class="hero-section">
           <h1 class="title">
    <mark>Application de gestion documentaire des stagiaires ( PDF )</mark>
</h1>

            
            <!-- Image du complexe industriel -->
            
            <img src="{{ asset('images/ocp-industrie.jpg') }}" alt="Complexe industriel OCP" class="factory-image">

            
            <div class="description">
                <p>Bienvenue dans l'application de gestion documentaire dédiée aux stagiaires du Groupe OCP. 
                Cette plateforme vous permet de gérer, organiser et consulter facilement tous vos documents PDF 
                dans un environnement sécurisé et intuitif.</p>
            </div>

        </section>
    </main>
</body>
</html>

 