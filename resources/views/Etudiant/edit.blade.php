@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'enregistrement d'un étudiant</title>
</head>
<body>
    <div class="container">
        <h2>Modifier l'Etudiant</h2>

        <form action="{{ route('etudiant.update', $etudiant->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" name="matricule" id="matricule" class="form-control @error('matricule') is-invalid @enderror" value="{{ old('matricule', $etudiant->matricule) }}" required>
                @error('matricule') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- nom -->
            <div class="form-group">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $etudiant->nom) }}" required>
                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- prénom -->

            <div class="form-group">
                <label for="prénom" class="form-label">Prénom(s)</label>
                <input type="text" name="prénom" id="prénom" class="form-control @error('prénom') is-invalid @enderror" value="{{ old('prénom', $etudiant->prénom) }}" required>
                @error('prénom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- photo-->
            <div class="form-group">
                <label for="photo" class="form-label">Photo</label>
                @if($etudiant->photo)
                    <div>
                        <img src="{{ asset('storage/' . $etudiant->photo) }}" alt="Photo actuelle" width="100">
                    </div>
                @endif
                <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror">
                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- adresse-->
            <div class="form-group">
                <label for="adresse" class="form-label">Adresse de l'étudiant</label>
                <input type="text" name="adresse" id="adresse" class="form-control @error('adresse') is-invalid @enderror" value="{{ old('adresse', $etudiant->adresse) }}" required>
                @error('adresse') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
             <!-- nationalité-->
             <div class="form-group">
                <label for="nationalité" class="form-label">Nationalité de l'étudiant</label>
                <input type="text" name="nationalité" id="nationalité" class="form-control @error('nationalité') is-invalid @enderror" value="{{ old('nationalité', $etudiant->nationalité) }}" required>
                @error('nationalité') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- num -->
            <div class="form-group">
                <label for="num" class="form-label">Numéro de téléphone</label>
                <input type="text" name="num" id="num" class="form-control @error('num') is-invalid @enderror" value="{{ old('num', $etudiant->num) }}" required>
                @error('num') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- naissance -->
            <div class="form-group">
                <label for="date_de_naissance" class="form-label">Date de naissance</label>
                <input type="date" name="date_de_naissance" id="date_de_naissance" class="form-control @error('date_de_naissance') is-invalid @enderror" value="{{ old('date_de_naissance', $etudiant->date_de_naissance) }}" required>
                @error('date_de_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- inscription 
            <div class="form-group">
                <label for="date_inscription" class="form-label">Date inscription</label>
                <input type="date" name="date_inscription" id="date_inscription" class="form-control @error('date_inscription') is-invalid @enderror" value="{{ old('date_inscription', $etudiant->date_inscription) }}" required>
                @error('date_inscription') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>-->

<!-- parent1 -->
            <div class="form-group">
                <label for="parent1_nom" class="form-label">Nom du parent/tuteur</label>
                <input type="text" name="parent1_nom" id="parent1_nom" class="form-control @error('parent1_nom') is-invalid @enderror" value="{{ old('parent1_nom', $etudiant->parent1_nom) }}" required>
                @error('parent1_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-group">
                <label for="parent1_tel" class="form-label">Numéro de téléphone du tuteur/parent</label>
                <input type="text" name="parent1_tel" id="parent1_tel" class="form-control @error('parent1_tel') is-invalid @enderror" value="{{ old('parent1_tel', $etudiant->parent1_tel) }}" required>
                @error('parent1_tel') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- parent2 -->
             <div class="form-group">
                <label for="parent2_nom" class="form-label">Nom du parent2 </label>
                <input type="text" name="parent2_nom" id="parent2_nom" class="form-control @error('parent2_nom') is-invalid @enderror" value="{{ old('parent2_nom', $etudiant->parent2_nom) }}" required>
                @error('parent2_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- num parent2 -->
            <div class="form-group">
                <label for="parent2_tel" class="form-label">Numéro de téléphone du parent2</label>
                <input type="text" name="parent2_tel" id="parent2_tel" class="form-control @error('parent2_tel') is-invalid @enderror" value="{{ old('parent2_tel', $etudiant->parent2_tel) }}" required>
                @error('parent2_tel') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
                        <!-- année académic 
            <div class="form-group">
                <label for="année_inscription" class="form-label">Année académique</label>
                <input type="text" name="année_inscription" id="année_inscription" class="form-control @error('année_inscription') is-invalid @enderror" value="{{ old('année_inscription', $etudiant->année_inscription) }}" required>
                @error('année_inscription') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>-->
            
                <!-- Sexe -->
            <div class="form-group">
                <label for="sexe" class="form-label">Sexe</label>
                <select name="sexe" id="sexe" class="form-select @error('sexe') is-invalid @enderror">
                    @foreach (['Masculin', 'Féminin'] as $type)
                        <option value="{{ $type }}" {{ old('sexe', $etudiant->sexe) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('sexe') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <!-- mode inscription 

            <div class="form-group">
                <label for="mode_inscription" class="form-label">Mode d'inscription</label>
                <select name="mode_inscription" id="mode_inscription" class="form-select @error('mode_inscription') is-invalid @enderror">
                    @foreach (['Payant', 'Bourse', 'Demi_Bourse'] as $type)
                        <option value="{{ $type }}" {{ old('mode_inscription', $etudiant->mode_inscription) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('mode_inscription') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> 
                      -->      <!-- etat 

            <div class="form-group">
                <label for="etat" class="form-label">Type de passage</label>
                <select name="etat" id="etat" class="form-select @error('etat') is-invalid @enderror">
                    @foreach (['Passe', 'Redouble'] as $type)
                        <option value="{{ $type }}" {{ old('etat', $etudiant->etat) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('etat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>-->
                <!-- formation 

            <div class="form-group">
                <label for="idFormation" class="form-label">Formation associée</label>
                <select name="idFormation" id="idFormation" class="form-select @error('idFormation') is-invalid @enderror">
                    @foreach ($formation as $formations)
                        <option value="{{ $formations->id }}" {{ old('idFormation', $etudiant->idFormation) == $formations->id ? 'selected' : '' }}>
                            {{ $formations->nom }}-
                            {{ $formations->niveau }}-
                            {{ $formations->cycle }}
                        </option>
                    @endforeach
                </select>
                @error('idFormation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>-->
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('etudiant.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
    @endpush  
</body>
</html>
@endsection
