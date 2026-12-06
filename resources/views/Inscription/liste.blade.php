<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Étudiants - {{ $formation->désignation }}</title>
    <style>
        @page {
            margin: 15mm;
        }
        
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            margin: 0 0 5px 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header h2 {
            font-size: 16px;
            margin: 0 0 10px 0;
            color: #333;
            font-weight: bold;
        }
        
        .infos-document {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .info-item {
            font-size: 11px;
        }
        
        .info-item strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 2px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            text-align: center;
        }
        
        .stat-card h4 {
            margin: 0 0 5px 0;
            font-size: 11px;
            color: #6c757d;
            text-transform: uppercase;
        }
        
        .stat-card .stat-value {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            color: #2c3e50;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th {
            background-color:rgb(250, 250, 251);
            color: black;
            border: 1px solid #1a252f;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 18px;
        }
        
        td {
            border: 1px solid rgb(9, 10, 10);
            padding: 8px;
            font-size: 18px;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color:rgb(253, 252, 252);
        }
        
        .sexe-masculin {
            font-weight: 600;
        }
        
        .sexe-feminin {
            font-weight: 600;
        }
        
        .total-row {
            font-weight: bold;
            background-color: #e8f4ff !important;
            border-top: 2px solid #3498db !important;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 10px;
            color:rgb(46, 54, 61);
        }
        
        .signature {
            margin-top: 40px;
            text-align: right;
            font-style: italic;
            color:rgb(48, 55, 61);
        }
        
        .signature-line {
            border-top: 1px solid rgb(7, 9, 12);
            width: 200px;
            margin-top: 40px;
            margin-left: auto;
        }
        
        .date-naissance {
            font-family: 'Courier New', monospace;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <div style="text-align: left; size: 25px;">MINISTERE DE L'ENSEIGNEMENT SUPERIEUR </div>
        <div style="text-align: left; size: 25px;">ET DE LA RECHERCHE SCIENTIFIQUE</div>
        <div style="text-align: left; size: 25px;">HAUTE ECOLE DU NUMERIQUE ET </div>
        <div style="text-align: left; size: 25px;">DES SCIENCES DES AFFAIRES</div>
        <div style="text-align: left; size: 25px;">TEL :</div>
        <div style="text-align: left; size: 25px;">BP : (R. BENIN)</div>
        <div style="text-align: right;size: 25px;">Année académique : {{ $annee_academique }}</div>

        <h1 style="size: 25px;">LISTE DES ÉTUDIANTS PAR FILIÈRE</h1>
        <h2 style="text-align: left; size: 20px;" >FILIÈRE : {{ $formation->désignation }}</h2>
    </div>
    
    <!-- Informations du document --
    <div class="infos-document">
        <div class="info-item">
            <strong>Date de génération</strong>
            {{ now()->format('d/m/Y à H:i') }}
        </div>
        <div class="info-item">
            <strong>Nombre total d'étudiants</strong>
            {{ $total }}
        </div>
        <div class="info-item">
            <strong>Code formation</strong>
            {{ $formation->code ?? 'N/A' }}
        </div>
    </div>
    
    <!-- Statistiques --
    <div class="stats-grid">
        <div class="stat-card">
            <h4>Masculin</h4>
            <p class="stat-value">{{ $countMasculin }}</p>
        </div>
        <div class="stat-card">
            <h4>Féminin</h4>
            <p class="stat-value">{{ $countFeminin }}</p>
        </div>
        <div class="stat-card">
            <h4>Âge moyen</h4>
            <p class="stat-value">
                @if($moyenneAge)
                    {{ $moyenneAge }} ans
                @else
                    N/A
                @endif
            </p>
        </div>
    </div>-->
    
    <!-- Tableau des étudiants -->
    <table>
        <thead>
            <tr>
                <th width="5%">N°</th>
                <th width="15%">Matricule</th>
                <th width="20%">Nom</th>
                <th width="25%">Prénoms</th>
                <th width="15%">Date naissance</th>
                <th width="10%">Sexe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donneesEtudiants as $index => $etudiant)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td><strong>{{ $etudiant['matricule'] }}</strong></td>
                    <td>{{ $etudiant['nom'] }}</td>
                    <td>{{ $etudiant['prenom'] }}</td>
                    <td class="date-naissance">{{ $etudiant['date_naissance'] }}</td>
                    <td class="{{ $etudiant['sexe'] == 'Masculin' ? 'sexe-masculin' : ($etudiant['sexe'] == 'Féminin' ? 'sexe-feminin' : '') }}">
                        {{ $etudiant['sexe'] }}
                    </td>
                </tr>
            @endforeach
            
            <!-- Ligne de total
            <tr class="total-row">
                <td colspan="5" align="right">
                    Total d'étudiants : {{ $total }}<br>
                    Dont {{ $countMasculin }} Masculin et {{ $countFeminin }} Féminin
                </td>
                <td colspan="2" align="center">
                    @if($moyenneAge)
                        Âge moyen: {{ $moyenneAge }} ans
                        @if($ageMin && $ageMax)
                            <br>(Min: {{ $ageMin }} ans, Max: {{ $ageMax }} ans)
                        @endif
                    @else
                        N/A
                    @endif
                </td>
            </tr> -->
        </tbody>
    </table>
    
    <!-- Signature -->
    <div class="signature">
        <p>Le Responsable de la Formation,</p>
        <div class="signature-line"></div>
        <p><strong>DE/HENSA</strong></p>
        <p>{{ now()->format('d/m/Y') }}</p>
    </div>
    
    <!-- Pied de page -->
    <div class="footer">
        <p>Document généré automatiquement par le Système de Gestion Académique</p>
        <p>© {{ date('Y') }} - Tous droits réservés</p>
    </div>
</body>
</html>