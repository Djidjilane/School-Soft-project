@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associer UE à ECUE</title>
    <style>
        /* Variables CSS */
        :root {
            --primary: #4361ee;
            --success: #28a745;
            --success-hover: #218838;
            --secondary: #6c757d;
            --secondary-hover: #5a6268;
            --background: #f8f9fa;
            --card-bg: #ffffff;
            --text: #212529;
            --border: #ced4da;
            --error-bg: #f8d7da;
            --error-text: #721c24;
            --error-border: #f5c6cb;
            --focus-shadow: rgba(40, 167, 69, 0.25);
            --placeholder: #6c757d;
        }

        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text);
            line-height: 1.5;
            padding: 20px;
        }

        /* Conteneur */
        .container {
            max-width: 800px;
            margin: 2rem auto;
            background: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        /* Titre */
        h2 {
            color: var(--text);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
            font-size: 1.5rem;
        }

        /* Formulaire */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
        }

        .form-control, 
        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.2s;
            background-color: var(--card-bg);
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--success);
            box-shadow: 0 0 0 3px var(--focus-shadow);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }

        /* Placeholder */
        .form-control::placeholder,
        .form-select option:disabled {
            color: var(--placeholder);
        }

        /* Validation */
        .is-invalid {
            border-color: var(--error-border);
            background-color: var(--error-bg);
        }

        .invalid-feedback {
            display: block;
            margin-top: 0.5rem;
            color: var(--error-text);
            font-size: 0.875rem;
        }

        /* Boutons */
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: var(--success-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-hover);
        }

        /* Groupe de boutons */
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Associer une UE à une ECUE</h2>

        <form action="{{ route('ue_ecue.store') }}" method="POST">
            @csrf

            <!-- UE -->
            <div class="form-group">
                <label for="idUE" class="form-label">UE associée</label>
                <select id="idUE" name="idUE" class="form-select @error('idUE') is-invalid @enderror" required>
                    <option value="" disabled selected>-- Sélectionner une UE --</option>
                    @foreach ($ues as $ue)
                        <option value="{{ $ue->id }}" {{ old('idUE') == $ue->id ? 'selected' : '' }}>
                            {{ $ue->nom }}
                        </option>
                    @endforeach
                </select>
                @error('idUE') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- ECUE -->
            <div class="form-group">
                <label for="idECUE" class="form-label">ECUE associée</label>
                <select id="idECUE" name="idECUE" class="form-select @error('idECUE') is-invalid @enderror" required>
                    <option value="" disabled selected>-- Sélectionner une ECUE --</option>
                    @foreach ($ecues as $ecue)
                        <option value="{{ $ecue->id }}" {{ old('idECUE') == $ecue->id ? 'selected' : '' }}>
                            {{ $ecue->nom }}
                        </option>
                    @endforeach
                </select>
                @error('idECUE') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Heures de cours -->
            <div class="form-group">
                <label for="nbrHcours" class="form-label">Nombre d'heures de cours</label>
                <input type="number" id="nbrHcours" name="nbrHcours" class="form-control @error('nbrHcours') is-invalid @enderror" 
                       value="{{ old('nbrHcours') }}" required min="0" step="0.5">
                @error('nbrHcours') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Heures de TD -->
            <div class="form-group">
                <label for="nbrHTD" class="form-label">Nombre d'heures de TD</label>
                <input type="number" id="nbrHTD" name="nbrHTD" class="form-control @error('nbrHTD') is-invalid @enderror" 
                       value="{{ old('nbrHTD') }}" required min="0" step="0.5">
                @error('nbrHTD') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Heures de TPE -->
            <div class="form-group">
                <label for="nbrHTPE" class="form-label">Nombre d'heures de TPE</label>
                <input type="number" id="nbrHTPE" name="nbrHTPE" class="form-control @error('nbrHTPE') is-invalid @enderror" 
                       value="{{ old('nbrHTPE') }}" required min="0" step="0.5">
                @error('nbrHTPE') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="crédits_ecue" class="form-label">Crédit affectés à l'ecue</label>
                <input type="number" id="crédits_ecue" name="crédits_ecue" class="form-control @error('crédits_ecue') is-invalid @enderror" 
                       value="{{ old('crédits_ecue') }}" required min="0" step="0.5">
                @error('crédits_ecue') 
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-success">Créer</button>
                <a href="{{ route('ue_ecue.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
@endsection