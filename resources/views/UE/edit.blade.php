@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Unité d'Enseignement</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --secondary: #6c757d;
            --secondary-hover: #5a6268;
            --background: #f8f9fa;
            --card-bg: #ffffff;
            --text: #212529;
            --border: #ced4da;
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
            color: var(--text);
            line-height: 1.5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 2rem auto;
            background: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        h2 {
            color: var(--text);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--focus-shadow);
        }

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
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-hover);
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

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
        <h2>Modifier l'UE</h2>

        <form action="{{ route('ue.update', $ue->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom" class="form-label">Nom de l'UE</label>
                <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                       value="{{ old('nom', $ue->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="crédits" class="form-label">Crédits</label>
                <input type="number" name="crédits" id="crédits" class="form-control @error('crédits') is-invalid @enderror" 
                value="{{ old('crédits', $ue->crédits) }}" required>
                @error('crédits') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="semestre" class="form-label">Semestre</label>
                <select name="semestre" id="semestre" class="form-select @error('semestre') is-invalid @enderror">
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('semestre', $ue->semestre) == $i ? 'selected' : '' }}>
                            Semestre {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('semestre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="typeUE" class="form-label">Type UE</label>
                <select name="typeUE" id="typeUE" class="form-select @error('typeUE') is-invalid @enderror">
                    @foreach (['Fondamentale', 'Spécialité', 'Méthodologie', 'Culture Générale'] as $type)
                        <option value="{{ $type }}" {{ old('typeUE', $ue->typeUE) == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
                @error('typeUE') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="idFormation" class="form-label">Formation associée</label>
                <select name="idFormation" id="idFormation" class="form-select @error('idFormation') is-invalid @enderror">
                    @foreach ($formation as $f)
                        <option value="{{ $f->id }}" {{ old('idFormation', $ue->idFormation) == $f->id ? 'selected' : '' }}>
                            {{ $f->nom }}
                        </option>
                    @endforeach
                </select>
                @error('idFormation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('ue.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
@endsection
