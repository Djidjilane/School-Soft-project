<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Relevé Annuel - {{ $etudiant->nom ?? '' }}</title>
    <style>
        @page { margin: 20px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.4; }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 { font-size: 18px; margin: 0; }
        .header h2 { font-size: 14px; color: #666; margin: 5px 0; }
        .student-info {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .label { font-weight: bold; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
        }
        th { background: #f2f2f2; }
        .semestre-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .bilan-annuel {
            margin-top: 30px;
            padding: 20px;
            border: 2px ;
            background: #f8fff9;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>UNIVERSITÉ – Haute École du Numérique et des Sciences des Affaires</h1>
    <h2>RELEVÉ ANNUEL DE NOTES – Année {{ $annee_academique ?? '' }}</h2>
</div>

<div class="student-info">
    <div class="info-grid">
        <div><span class="label">Matricule :</span> {{ $etudiant->matricule ?? '' }}</div>
        <div><span class="label">Nom :</span> {{ strtoupper($etudiant->nom ?? '') }}</div>
        <div><span class="label">Prénom :</span> {{ $etudiant->prénom ?? $etudiant->prenom ?? '' }}</div>
    </div>

    <div class="info-grid" style="margin-top:10px;">
        <div><span class="label">Formation :</span> 
            @php
                $formationNom = $formation->nom ?? $formation->désignation ?? null;
            @endphp
            {{ is_string($formationNom) ? $formationNom : 'Non spécifiée' }}
        </div>
        <div><span class="label">Niveau :</span> {{ $formation->niveau ?? 'Non spécifié' }}</div>
        <div><span class="label">Année :</span> {{ $annee_academique ?? '' }}</div>
    </div>
</div>

@foreach($semestres ?? [] as $numSemestre => $data)
    <div class="semestre-section">
        <h3>Semestre {{ $numSemestre }}</h3>
        <table>
            <thead>
                <tr>
                    <th>UE</th>
                    <th>Crédits</th>
                    <th>Moyenne</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['ues'] ?? [] as $ue)
                    <tr>
                        <td>{{ is_string($ue['nom'] ?? null) ? $ue['nom'] : '-' }}</td>
                        <td>{{ is_numeric($ue['credits'] ?? null) ? $ue['credits'] : '-' }}</td>
                        <td>
                            @if(isset($ue['moyenne']) && is_numeric($ue['moyenne']))
                                {{ number_format($ue['moyenne'], 2) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            {{ isset($ue['valide']) && $ue['valide'] ? 'Validée' : 'Non validée' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p>
            <strong>Moyenne semestre :</strong>
            @if(isset($data['moyenne_semestre']) && is_numeric($data['moyenne_semestre']))
                {{ number_format($data['moyenne_semestre'], 2) }}
            @else
                -
            @endif
            |
            <strong>Crédits :</strong>
            {{ is_numeric($data['total_credits'] ?? null) ? $data['total_credits'] : 0 }}/{{ is_numeric($data['total_credits_possibles'] ?? null) ? $data['total_credits_possibles'] : 0 }}
            |
            <strong>UE validées :</strong>
            {{ is_numeric($data['ues_validees'] ?? null) ? $data['ues_validees'] : 0 }}/{{ is_numeric($data['total_ues'] ?? null) ? $data['total_ues'] : 0 }}
        </p>
    </div>
@endforeach

<div class="bilan-annuel">
    <h3 style="text-align:center;">BILAN ANNUEL</h3>
    <p style="text-align:center; font-size:14px;">
        <strong>Moyenne annuelle :</strong>
        @if(isset($bilan_annuel['moyenne_annuelle']) && is_numeric($bilan_annuel['moyenne_annuelle']))
            {{ number_format($bilan_annuel['moyenne_annuelle'], 2) }}/20
        @else
            -/20
        @endif
        <br>
        <strong>Crédits obtenus :</strong>
        {{ is_numeric($bilan_annuel['total_credits_obtenus'] ?? null) ? $bilan_annuel['total_credits_obtenus'] : 0 }}/{{ is_numeric($bilan_annuel['total_credits_possibles'] ?? null) ? $bilan_annuel['total_credits_possibles'] : 0 }}
        ({{ is_numeric($bilan_annuel['taux_reussite_credits'] ?? null) ? number_format($bilan_annuel['taux_reussite_credits'], 2) : 0 }}%)
        <br>
        <strong>UE validées :</strong>
        {{ is_numeric($bilan_annuel['total_ues_validees'] ?? null) ? $bilan_annuel['total_ues_validees'] : 0 }}/{{ is_numeric($bilan_annuel['total_ues'] ?? null) ? $bilan_annuel['total_ues'] : 0 }}
        <br>
        <strong>Statut :</strong> {{ is_string($bilan_annuel['statut'] ?? null) ? $bilan_annuel['statut'] : 'Non défini' }}
    </p>
</div>

<div style="margin-top:40px; display:flex; justify-content:space-around;">
    <div style="text-align:center;">
        <div style="border-top:1px solid #000; width:200px; margin-bottom:5px;"></div>
        Responsable de Formation
    </div>
    <div style="text-align:center;">
        <div style="border-top:1px solid #000; width:200px; margin-bottom:5px;"></div>
        Chef de Département
    </div>
</div>

<div style="text-align:center; margin-top:20px; font-size:10px;">
    Document généré le {{ $date_edition ?? now()->format('d/m/Y à H:i') }}
</div>

</body>
</html>