<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inscription - {{ config('app.name', 'Scool Soft') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body, html {
            height: 100%;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        .login-left {
            flex: 1;
            background: 
                linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)),
                url('/img/téléchargement.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            color: white;
        }

        .welcome-text {
            max-width: 500px;
            margin: 0 auto;
        }

        .welcome-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .welcome-subtitle {
            font-size: 1.2rem;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .features {
            list-style: none;
            margin-top: 30px;
        }

        .features li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            font-size: 1.1rem;
        }

        .features i {
            color: #4361ee;
            margin-right: 10px;
            font-size: 1.3rem;
        }

        .login-right {
            width: 500px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #6c757d;
            font-size: 1rem;
        }

        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-input:focus {
            outline: none;
            border-color: #4361ee;
            background: white;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-input.error {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message i {
            font-size: 0.875rem;
        }

        .register-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .register-button:hover {
            background: linear-gradient(135deg, #3a56d4, #2d46c1);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e1e5e9;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .already-registered {
            text-align: center;
            margin-top: 20px;
        }

        .already-registered a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .already-registered a:hover {
            color: #2d46c1;
            text-decoration: underline;
        }

        .session-status {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.95rem;
        }

        .session-status.error {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 1024px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                max-width: 500px;
                margin: 0 auto;
                padding: 30px;
            }
        }

        @media (max-width: 480px) {
            .login-right {
                padding: 20px;
            }

            .welcome-title {
                font-size: 2.2rem;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-right {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Section gauche avec image de fond (identique à la connexion) -->
        <div class="login-left">
            <div class="welcome-text">
                <h1 class="welcome-title">Bienvenue</h1>
                <p class="welcome-subtitle">
                    Créez votre compte pour accéder au système de gestion des notes académiques.
                </p>
                
                <ul class="features">
                    <li><i class="fas fa-check-circle"></i> Gestion complète des étudiants</li>
                    <li><i class="fas fa-check-circle"></i> Saisie et consultation des notes</li>
                    <li><i class="fas fa-check-circle"></i> Suivi académique détaillé</li>
                    <li><i class="fas fa-check-circle"></i> Rapports et statistiques</li>
                </ul>
            </div>
        </div>

        <!-- Section droite avec formulaire d'inscription -->
        <div class="login-right">
            <div class="login-header">
                <div class="login-logo">Scool Soft</div>
                <p class="login-subtitle">Créez votre compte</p>
            </div>

            <!-- Message d'erreur global -->
            @if ($errors->any())
                <div class="session-status error">
                    <i class="fas fa-exclamation-circle"></i>
                    Erreur d'inscription. Veuillez vérifier les champs ci-dessous.
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="login-form">
                @csrf

                <!-- Nom complet -->
                <div class="form-group">
                    <label for="name" class="form-label">Nom complet</label>
                    <input id="name" 
                           class="form-input @error('name') error @enderror" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus 
                           autocomplete="name"
                           placeholder="Votre nom et prénom">
                    
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Adresse Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input id="email" 
                           class="form-input @error('email') error @enderror" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="username"
                           placeholder="votre@email.com">
                    
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" 
                           class="form-input @error('password') error @enderror"
                           type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Minimum 8 caractères">
                    
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Confirmation du mot de passe -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input id="password_confirmation" 
                           class="form-input @error('password_confirmation') error @enderror"
                           type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Retaper votre mot de passe">
                    
                    @error('password_confirmation')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Bouton d'inscription -->
                <button type="submit" class="register-button">
                    <i class="fas fa-user-plus"></i>
                    S'inscrire
                </button>

                <!-- Lien vers la connexion -->
                <div class="already-registered">
                    <a href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i>
                        Déjà inscrit ? Se connecter
                    </a>
                </div>
            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} School Soft. Tous droits réservés.
            </div>
        </div>
    </div>

    <script>
        // Animations pour les champs de formulaire (identique à la page de connexion)
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-input');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Validation en temps réel
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordConfirmInput = document.getElementById('password_confirmation');

            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    if (this.value.length > 0) {
                        this.classList.remove('error');
                    }
                });
            }

            emailInput.addEventListener('input', function() {
                if (this.value && this.value.includes('@')) {
                    this.classList.remove('error');
                }
            });

            passwordInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    this.classList.remove('error');
                }
            });

            passwordConfirmInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    this.classList.remove('error');
                }
            });

            // Effet de saisie
            const formInputs = document.querySelectorAll('.form-input');
            formInputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value) {
                        this.style.backgroundColor = '#ffffff';
                    } else {
                        this.style.backgroundColor = '#f8f9fa';
                    }
                });
            });
        });

        // Empêcher le double-clic et afficher le chargement
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('.register-button');
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Inscription en cours...';
            submitButton.disabled = true;
        });
    </script>
</body>
</html>