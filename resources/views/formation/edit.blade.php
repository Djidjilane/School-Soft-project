@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la formation</title>
    <style>
        /* Reset et variables CSS */
        :root {
            --primary-color: #4361ee;
            --primary-hover: #3a56d4;
            --secondary-color: #6c757d;
            --secondary-hover: #5a6268;
            --background: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #212529;
            --border-color: #ced4da;
            --error-bg: #f8d7da;
            --error-text: #721c24;
            --error-border: #f5c6cb;
            --focus-shadow: rgba(67, 97, 238, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--background);
            color: var(--text-color);
            line-height: 1.5;
            padding: 20px;
        }

        /* Conteneur principal */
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
            color: var(--text-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 1.75rem;
        }

        /* Groupes de formulaire */
        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Labels */
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-color);
        }

        /* Champs de formulaire */
        .form-control,
        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.15s, box-shadow 0.15s;
            background-color: var(--card-bg);
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--focus-shadow);
        }

        /* Validation des erreurs */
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

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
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
        <h2>Modifier la formation</h2>

        <form action="{{ route('formation.update', $formation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la formation</label>
                <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $formation->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="niveau" class="form-label">Niveau</label>
                <select id="niveau" name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('niveau', $formation->niveau) == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('niveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="cycle" class="form-label">Cycle</label>
                <select id="cycle" name="cycle" class="form-select @error('cycle') is-invalid @enderror" required>
                    <option value="Licence" {{ old('cycle', $formation->cycle) == 'Licence' ? 'selected' : '' }}>Licence</option>
                    <option value="Master" {{ old('cycle', $formation->cycle) == 'Master' ? 'selected' : '' }}>Master</option>
                    <option value="Doctorat" {{ old('cycle', $formation->cycle) == 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                </select>
                @error('cycle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('formation.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
@endsection