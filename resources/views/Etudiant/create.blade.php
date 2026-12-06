@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Etudiant</title>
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

        /* Reset et base */
    
      
        
       
        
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
</head>
<body>
    <div class="container">
        <h2>Ajouter un Etudiant</h2>

        <form action="{{ route('etudiant.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- matricule -->
            <div class="form-group">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" name="matricule" id="matricule" class="form-control @error('matricule') is-invalid @enderror" value="{{ old('matricule') }}" required>
                @error('matricule') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- nom -->
            <div class="form-group">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- prénom -->

            <div class="form-group">
                <label for="prénom" class="form-label">Prénom(s)</label>
                <input type="text" name="prénom" id="prénom" class="form-control @error('prénom') is-invalid @enderror" value="{{ old('prénom') }}" required>
                @error('prénom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- photo-->
            <div class="form-group">
                <label for="photo" class="form-label">Photo</label>
                <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" value="{{ old('nom') }}" required>
                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- adresse-->
            <div class="form-group">
                <label for="adresse" class="form-label">Adresse de l'étudiant</label>
                <input type="text" name="adresse" id="adresse" class="form-control @error('adresse') is-invalid @enderror" value="{{ old('adresse') }}" required>
                @error('adresse') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
             <!-- nationalité-->
             <div class="form-group">
                <label for="nationalité" class="form-label">Nationalité de l'étudiant</label>
                <input type="text" name="nationalité" id="nationalité" class="form-control @error('nationalité') is-invalid @enderror" value="{{ old('nationalité') }}" required>
                @error('nationalité') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- num -->
            <div class="form-group">
                <label for="num" class="form-label">Numéro de téléphone</label>
                <input type="text" name="num" id="num" class="form-control @error('num') is-invalid @enderror" value="{{ old('num') }}" required>
                @error('num') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- naissance -->
            <div class="form-group">
                <label for="date_de_naissance" class="form-label">Date de naissance</label>
                <input type="date" name="date_de_naissance" id="date_de_naissance" class="form-control @error('date_de_naissance') is-invalid @enderror" value="{{ old('date_de_naissance') }}" required>
                @error('date_de_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            

<!-- parent1 -->
            <div class="form-group">
                <label for="parent1_nom" class="form-label">Nom du parent/tuteur</label>
                <input type="text" name="parent1_nom" id="parent1_nom" class="form-control @error('parent1_nom') is-invalid @enderror" value="{{ old('parent1_nom') }}" >
                @error('parent1_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-group">
                <label for="parent1_tel" class="form-label">Numéro de téléphone du tuteur/parent</label>
                <input type="text" name="parent1_tel" id="parent1_tel" class="form-control @error('parent1_tel') is-invalid @enderror" value="{{ old('parent1_tel') }}" >
                @error('parent1_tel') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- parent2 -->
             <div class="form-group">
                <label for="parent2_nom" class="form-label">Nom du parent2 </label>
                <input type="text" name="parent2_nom" id="parent2_nom" class="form-control @error('parent2_nom') is-invalid @enderror" value="{{ old('parent2_nom') }}" >
                @error('parent2_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- num parent2 -->
            <div class="form-group">
                <label for="parent2_tel" class="form-label">Numéro de téléphone du parent2</label>
                <input type="text" name="parent2_tel" id="parent2_tel" class="form-control @error('parent2_tel') is-invalid @enderror" value="{{ old('parent2_tel') }}" >
                @error('parent2_tel') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
                <!-- Sexe -->
            <div class="form-group">
                <label for="sexe" class="form-label">Sexe</label>
                <select name="sexe" id="sexe" class="form-select @error('sexe') is-invalid @enderror">
                    @foreach (['Masculin', 'Féminin'] as $type)
                        <option value="{{ $type }}" {{ old('sexe') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('sexe') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-success">Créer</button>
                <a href="{{ route('etudiant.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/create.css') }}">
    @endpush
</body>
</html>
@endsection