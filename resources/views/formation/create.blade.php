@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
            padding: 20px;
        }
        
        /* Conteneur principal */
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        /* Titre */
        h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e1e5eb;
            font-size: 24px;
        }
        
        /* Formulaire */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #495057;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #80bdff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }
        
        /* Validation */
        .is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        /* Boutons */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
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
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
    <title>Ajouter une formation</title>
    
</head>
<body>
    <div class="container">
        <h2>Ajouter une formation</h2>

        <form action="{{ route('formation.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom" class="form-label">Nom de la formation</label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="désignation" class="form-label">Désignation de la formation</label>
                <input type="text" id="désignation" name="désignation" class="form-control @error('désignation') is-invalid @enderror" value="{{ old('désignation') }}" required>
                @error('désignation')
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
           
            <div class="btn-group">
                <button type="submit" class="btn btn-success">Enregistrer</button>
                <a href="{{ route('formation.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
    @push('styles')
<link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endpush
</body>
</html>
@endsection