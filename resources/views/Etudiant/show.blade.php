@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Étudiant - {{ $etudiant->nom }} {{ $etudiant->prénom }}</title>
    <style>
        /* Variables CSS */
        :root {
            --primary: #4361ee;
            --primary-light: #eef2ff;
            --secondary: #6c757d;
            --dark: #343a40;
            --light: #ffffff;
            --background: #f8f9fa;
            --border: #dee2e6;
            --text: #212529;
            --text-light: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--background);
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--light);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: var(--primary);
            color: var(--light);
            padding: 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .student-title h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .btn-edit {
            background: white;
            color: var(--primary);
        }

        .content {
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .content {
                grid-template-columns: 250px 1fr;
            }
        }

        .profile-section {
            text-align: center;
        }

        .profile-photo-container {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 5px solid var(--primary-light);
        }

        .profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .default-photo {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), #3a56d4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
            font-weight: bold;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
        }

        .info-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-light);
        }

        .info-item {
            margin-bottom: 10px;
            display: flex;
        }

        .info-label {
            font-weight: 600;
            min-width: 150px;
            color: var(--dark);
        }

        .info-value {
            color: var(--text);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-actions {
                width: 100%;
                justify-content: center;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <div class="student-title">
                    <h1>{{ $etudiant->nom }} {{ $etudiant->prénom }}</h1>
                    <div>Matricule: {{ $etudiant->matricule }}</div>
                </div>
                <div class="header-actions">
                    <a href="{{ route('etudiant.index') }}" class="btn btn-back">Retour</a>
                    <a href="{{ route('etudiant.edit', $etudiant->id) }}" class="btn btn-edit">Modifier</a>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="profile-section">
                <div class="profile-photo-container">
                    @if($etudiant->photo)
                        <img src="{{ asset('storage/' . $etudiant->photo) }}" 
                             alt="Photo" 
                             class="profile-photo">
                    @else
                        <div class="default-photo">
                            {{ strtoupper(substr($etudiant->nom, 0, 1) . substr($etudiant->prénom, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <h3>{{ $etudiant->nom }} {{ $etudiant->prénom }}</h3>
                <p>{{ $etudiant->matricule }}</p>
            </div>
            
            <div class="info-section">
                <div class="info-grid">
                    <div class="info-card">
                        <h3>Informations Personnelles</h3>
                        <div class="info-item">
                            <span class="info-label">Nom complet:</span>
                            <span class="info-value">{{ $etudiant->nom }} {{ $etudiant->prénom }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date de naissance:</span>
                            <span class="info-value">
                                {{ \Carbon\Carbon::parse($etudiant->date_de_naissance)->format('d/m/Y') }}
                                ({{ \Carbon\Carbon::parse($etudiant->date_de_naissance)->age }} ans)
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Sexe:</span>
                            <span class="info-value">{{ $etudiant->sexe }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nationalité:</span>
                            <span class="info-value">{{ $etudiant->nationalité }}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3>Coordonnées</h3>
                        <div class="info-item">
                            <span class="info-label">Adresse:</span>
                            <span class="info-value">{{ $etudiant->adresse }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Téléphone:</span>
                            <span class="info-value">{{ $etudiant->num }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Matricule:</span>
                            <span class="info-value">{{ $etudiant->matricule }}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3>Parents</h3>
                        <div class="info-item">
                            <span class="info-label">Parent 1:</span>
                            <span class="info-value">
                                {{ $etudiant->parent1_nom }}<br>
                                {{ $etudiant->parent1_tel }}
                            </span>
                        </div>
                        @if($etudiant->parent2_nom)
                        <div class="info-item">
                            <span class="info-label">Parent 2:</span>
                            <span class="info-value">
                                {{ $etudiant->parent2_nom }}<br>
                                {{ $etudiant->parent2_tel }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Section inscriptions (simplifiée) 
                <div style="margin-top: 30px;">
                    <h3 style="color: var(--primary); margin-bottom: 15px;">Inscriptions</h3>
                    @if($etudiant->inscription && $etudiant->inscription->count() > 0)
                        <p>Cet étudiant a {{ $etudiant->inscription->count() }} inscription(s)</p>
                        <-- Note: Vous ne pourrez pas afficher les détails des inscriptions 
                             car elles ne sont pas chargées avec les relations --
                    @else
                        <p style="color: var(--text-light); font-style: italic;">
                            Aucune inscription trouvée pour cet étudiant.
                        </p>
                    @endif
                </div>-->
            </div>
        </div>
    </div>
</body>
</html>
@endsection