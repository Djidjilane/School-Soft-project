@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une formation</title>
    <style>
        /* Reset et variables */
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --success: #2ecc71;
            --success-dark: #27ae60;
            --secondary: #95a5a6;
            --secondary-dark: #7f8c8d;
            --danger: #e74c3c;
            --light: #ffffff;
            --dark: #2c3e50;
            --border: #ecf0f1;
            --text: #333333;
            --invalid: #f8d7da;
            --invalid-border: #f5c6cb;
            --invalid-text: #721c24;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: var(--text);
            line-height: 1.6;
            padding: 20px;
        }
        
        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: var(--light);
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        /* Titre */
        h2 {
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 24px;
        }
        
        /* Formulaire */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: var(--light);
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        /* Validation */
        .is-invalid {
            border-color: var(--invalid-border);
            background-color: var(--invalid);
        }
        
        .invalid-feedback {
            color: var(--invalid-text);
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
        
        /* Boutons */
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
        }
        
        .btn-success {
            background-color: var(--success);
            color: var(--light);
        }
        
        .btn-success:hover {
            background-color: var(--success-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: var(--light);
        }
        
        .btn-secondary:hover {
            background-color: var(--secondary-dark);
            transform: translateY(-2px);
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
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
        <h2>Ajouter une formation</h2>

        <form action="{{ route('formation.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la formation</label>
                <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="cycle" class="form-label">Cycle</label>
                <select id="cycle" name="cycle" class="form-select @error('cycle') is-invalid @enderror" required>
                    <option value="Licence" {{ old('cycle') == 'Licence' ? 'selected' : '' }}>Licence</option>
                    <option value="Master" {{ old('cycle') == 'Master' ? 'selected' : '' }}>Master</option>
                    <option value="Doctorat" {{ old('cycle') == 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                </select>
                @error('cycle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="niveau" class="form-label">Niveau</label>
                <select id="niveau" name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('niveau') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                @error('niveau')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="désignation" class="form-label">Désignation de la formation</label>
                <input type="text" id="désignation" name="désignation" class="form-control @error('désignation') is-invalid @enderror" value="{{ old('désignation') }}" required>
                @error('désignation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-success">Enregistrer</button>
                <a href="{{ route('formation.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
@endsection