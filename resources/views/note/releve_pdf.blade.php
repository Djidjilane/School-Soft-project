<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relevé de Notes - {{ $etudiant->nom }}</title>
    <style>
        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
        }

        /* En-tête académique */
        .academic-header {
            border: 2px solid #000;
            padding: 20px;
            margin-bottom: 20px;
            page-break-after: avoid;
        }

        .header-title {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
        }

        .header-title h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .academic-year {
            font-size: 14px;
            font-weight: bold;
            font-style: italic;
        }

        /* Tableau des informations de l'étudiant */
        .student-info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .student-info-table td {
            padding: 8px 10px;
            vertical-align: top;
            border: none;
        }

        .info-label {
            font-weight: bold;
            color: rgb(3, 8, 13);
            white-space: nowrap;
            min-width: 10px;
        }

        .info-value {
            color: #34495e;
            word-break: break-word;
        }

        .filiere-value {
            font-weight: bold;
        }

        /* Tableau des notes - Structure corrigée */
        .grades-table {
            margin-bottom: 20px;
            border: 1px solid #000;
            page-break-inside: avoid;
        }

        .academic-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            table-layout: fixed;
        }

        .academic-table th {
            background:rgb(236, 239, 241);
            color: rgb(1, 31, 51);
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #000;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .academic-table td {
            padding: 5px 4px;
            border: 1px solid #ddd;
            vertical-align: middle;
            word-wrap: break-word;
            overflow: hidden;
        }

        /* Définition des largeurs de colonnes fixes */
        .col-code { width: 8%; }
        .col-name { width: 34%; }
        .col-cc1 { width: 8%; }
        .col-cc2 { width: 8%; }
        .col-examen { width: 8%; }
        .col-rattrapage { width: 8%; }
        .col-moyenne { width: 8%; }
        .col-credits { width: 6%; }
        .col-status { width: 10%; }

        /* Lignes UE */
        .ue-header {
            background: #f8f9fa;
        }

        .ue-header td {
            border-bottom: 2px solid #000;
            border-top: 2px solid #000;
        }

        .ue-info {
            padding: 6px !important;
        }

        .ue-main {
            margin-bottom: 3px;
        }

        .ue-main strong {
            font-size: 10px;
        }

        .ue-type {
            background: rgb(247, 250, 253);
            color: black;
            padding: 1px 6px;
            border-radius: 2px;
            font-size: 8px;
            font-weight: bold;
            margin-left: 10px;
        }

        .ue-details {
            font-size: 8px;
            color: #666;
        }

        /* Lignes ECUE */
        .ecue-row td {
            border-bottom: 1px solid #f0f0f0;
        }

        .ecue-name {
            padding-left: 15px !important;
        }

        .ecue-code {
            font-family: monospace;
            font-size: 8px;
            color: #666;
        }

        .coeff {
            font-size: 8px;
            color: #888;
            margin-left: 3px;
        }

        /* Cellules spécifiques */
        .code-cell {
            text-align: center;
            font-weight: bold;
        }

        .note-cell {
            text-align: center;
        }

        .moyenne-cell {
            text-align: center;
            font-weight: bold;
        }

        .credits-cell {
            text-align: center;
            font-weight: bold;
        }

        .status-cell {
            text-align: center;
        }

        /* Styles pour les notes et statuts */
        .note-good {
            color: rgb(15, 16, 15);
            font-weight: bold;
        }

        .note-poor {
            color: rgb(17, 16, 16);
            font-weight: bold;
        }

        .note-rattrapage {
            color: rgb(16, 15, 15);
            font-weight: bold;
        }

        .success {
            color: rgb(12, 13, 13);
        }

        .danger {
            color: rgb(15, 14, 14);
        }

        .na {
            color: #95a5a6;
            font-style: italic;
        }

        .status {
            padding: 2px 6px;
            border-radius: 2px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }

        .status.valid {
            background: rgb(251, 253, 252);
            color: rgb(19, 20, 20);
            border: 1px solid rgba(15, 16, 15, 0.49);
        }

        .status.invalid {
            background: rgb(237, 235, 235);
            color: rgb(10, 9, 9);
            border: 1px solid rgb(11, 10, 10);
        }

        .status.pending {
            background: rgb(253, 252, 246);
            color: rgb(13, 13, 13);
            border: 1px solid rgb(18, 18, 18);
        }

        /* Bilan académique */
        .academic-summary {
            border: 2px solid #000;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .summary-header {
            background: rgb(250, 253, 255);
            color: black;
            padding: 10px 15px;
            border-bottom: 2px solid #000;
        }

        .summary-header h3 {
            margin: 0;
            font-size: 13px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-content {
            padding: 15px;
        }

        .summary-grid {
            display: table;
            width: 100%;
        }

        .summary-row {
            display: table-row;
        }

        .summary-item {
            display: table-cell;
            text-align: center;
            padding: 10px;
            border-right: 1px solid #ddd;
            width: 25%;
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-value {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 3px;
            color: rgb(8, 8, 8);
        }

        .summary-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .academic-mention {
            background: #f8f9fa;
            padding: 10px 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
            margin-top: 10px;
        }

        .mention {
            margin-left: 8px;
            font-weight: bold;
            font-size: 12px;
        }

        .mention.excellent { color: rgb(9, 10, 9); }
        .mention.very-good { color: rgb(10, 10, 10); }
        .mention.good { color: rgb(7, 7, 7); }

        /* État vide */
        .no-grades {
            text-align: center;
            padding: 40px 15px;
            border: 2px solid #ddd;
            margin-bottom: 20px;
        }

        .no-grades h3 {
            color: #666;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .no-grades p {
            color: #888;
            font-size: 11px;
        }

        /* Pied de page */
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        /* Gestion des sauts de page */
        .page-break {
            page-break-before: always;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        /* Responsive pour PDF */
        @media print {
            body {
                padding: 10px;
                font-size: 10px;
            }

            .academic-header,
            .grades-table,
            .academic-summary {
                border: 2px solid #000 !important;
                margin-bottom: 15px !important;
            }

            .academic-table {
                font-size: 8px;
            }

            .header-title h1 {
                font-size: 16px;
            }
        }
    </style>
</head>
<!-- ...Garde ton <head> et <style> tels quels, juste assure-toi que tu as :
     .keep-together { page-break-inside: avoid; } -->

     <body>
<div class="container">
    <!-- En-tête académique -->
    <div class="academic-header keep-together">
        <div class="header-title">
            <h1>RELEVÉ DE NOTES</h1>
            <div class="academic-year">Année Académique : {{ $annee_academique }}</div>
            <div style="text-align:right; font-weight:bold; font-style:italic;">SEMESTRE : {{ $semestre }}</div>
        </div>

        <div class="student-info">
            <table class="student-info-table">
                <tr>
                    <td style="width:50%; vertical-align:top;">
                        <table style="width:100%">
                            <tr><td class="info-label">Matricule :</td><td class="info-value">{{ $etudiant->matricule }}</td></tr>
                            <tr><td class="info-label">Nom :</td><td class="info-value">{{ strtoupper($etudiant->nom) }}</td></tr>
                            <tr><td class="info-label">Date de naissance :</td>
                                <td class="info-value">
                                    @if($etudiant->date_de_naissance)
                                        {{ \Carbon\Carbon::parse($etudiant->date_de_naissance)->format('d/m/Y') }}
                                    @else Non renseignée @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width:50%; vertical-align:top;">
                        <table style="width:100%">
                            <tr><td class="info-label">Prénoms :</td><td class="info-value">{{ $etudiant->prénom }}</td></tr>
                            <tr><td class="info-label">Sexe :</td><td class="info-value">{{ $etudiant->sexe ?? 'Non spécifié' }}</td></tr>
                            <tr><td class="info-label">Cycle :</td><td class="info-value">{{ $formation->cycle ?? 'Non spécifié' }}</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <table style="width:100%">
                            <tr><td class="info-label">Filière :</td><td class="info-value filiere-value">{{ $formation->désignation ?? $formation->nom ?? 'Non spécifiée' }}</td></tr>
                        </table>
                    </td>
                </tr>
                @if(isset($formation->niveau))
                <tr>
                    <td colspan="2">
                        <table style="width:100%">
                            <tr><td class="info-label">Niveau :</td><td class="info-value">{{ $formation->niveau }}</td></tr>
                        </table>
                    </td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- Tableau des notes -->
    @if($ues && count($ues) > 0)
    <div class="grades-table keep-together">
        <table class="academic-table">
            <thead>
                <tr>
                    <th class="col-code">Code</th>
                    <th class="col-name">UE / ECUE</th>
                    <th class="col-credits">Crédits</th>
                    <th class="col-moyenne">Note/20</th>
                    <th class="col-status">Statut</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $uesCollection = collect($ues);
                    $uesParSemestre = $uesCollection->groupBy('semestre');
                @endphp

                @foreach($uesParSemestre as $semestre => $uesSemestre)
                    @foreach($uesSemestre as $ue)
                        <!-- Wrapper UE + ECUE pour éviter la coupure Dompdf -->
                        <tbody class="keep-together">
                            <tr class="ue-header">
                                <td class="code-cell col-code"><strong>{{ $ue['reference'] ?? 'UE'.$loop->iteration }}</strong></td>
                                <td class="ue-info col-name"><strong>{{ $ue['nom'] }}</strong></td>
                                <td class="credits-cell col-credits"><strong>{{ $ue['credits'] }}</strong></td>
                                <td class="moyenne-cell col-moyenne">
                                    @if($ue['moyenne_ue'] !== null)
                                        <strong>{{ number_format($ue['moyenne_ue'],2) }}</strong>
                                    @else <span class="na">-</span> @endif
                                </td>
                                <td class="status-cell col-status">
                                    @if($ue['moyenne_ue'] !== null)
                                        <span>{{ $ue['est_validee'] ? 'Validée' : 'Non validée' }}</span>
                                    @else <span class="status pending">En attente</span> @endif
                                </td>
                            </tr>

                            @foreach($ue['ecues'] as $ecue)
                            <tr class="ecue-row">
                                <td class="code-cell col-code">{{ $ecue['reference'] ?? $ecue['référence'] ?? 'EC'.$loop->iteration }}</td>
                                <td class="ecue-name col-name">{{ $ecue['nom'] }} @if(isset($ecue['coefficient'])) <span class="coeff">(Coeff: {{ $ecue['coefficient'] }})</span> @endif</td>
                                <td class="credits-cell col-credits">{{ $ecue['credits'] ?? 1 }}</td>
                                <td class="moyenne-cell col-moyenne">
                                    @if($ecue['moyenne'] !== null)
                                        <span class="{{ $ecue['moyenne'] >= 10 ? 'note-good' : 'note-poor' }}">{{ number_format($ecue['moyenne'],2) }}</span>
                                    @else <span class="na">-</span> @endif
                                </td>
                                <td class="status-cell col-status">
                                    @if($ecue['moyenne'] !== null)
                                        <span class="status {{ $ecue['moyenne'] >= 10 ? 'valid' : 'invalid' }}">{{ $ecue['moyenne'] >= 10 ? 'Validé' : 'Non validé' }}</span>
                                    @else <span class="status pending">En cours</span> @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                        <!-- Séparation visuelle -->
                        <tr><td colspan="5" style="height:5px; background-color:#f8f9fa;"></td></tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Bilan académique -->
    <div class="academic-summary keep-together">
        <div class="summary-header"><h3>BILAN DU SEMESTRE</h3></div>
        <div class="summary-content">
            <div class="summary-grid">
                <div class="summary-row">
                    <div class="summary-item"><div class="summary-value">{{ $bilan['nombre_ue_validees'] }}/{{ $bilan['total_ue'] }}</div><div class="summary-label">UE Validées</div></div>
                    <div class="summary-item"><div class="summary-value">{{ $bilan['credits_obtenus'] }}/{{ $bilan['total_credits'] }}</div><div class="summary-label">Crédits Obtenus</div></div>
                    <div class="summary-item"><div class="summary-value {{ $bilan['moyenne_generale'] !== null ? ($bilan['moyenne_generale'] >= 10 ? 'success' : 'danger') : '' }}">
                        @if($bilan['moyenne_generale'] !== null) {{ number_format($bilan['moyenne_generale'],2) }}/20 @else N/A @endif
                    </div><div class="summary-label">Moyenne Générale</div></div>
                    <div class="summary-item"><div class="summary-value">{{ $bilan['taux_reussite'] ?? 0 }}%</div><div class="summary-label">Taux de Réussite</div></div>
                </div>
            </div>

            @if($bilan['moyenne_generale'] !== null)
            <div class="academic-mention">
                <strong>Mention :</strong>
                <span class="mention {{ $bilan['moyenne_generale'] >= 16 ? 'excellent' : ($bilan['moyenne_generale'] >= 14 ? 'very-good' : ($bilan['moyenne_generale'] >= 12 ? 'good' : '')) }}">
                    @if($bilan['moyenne_generale'] >= 16) Très Bien
                    @elseif($bilan['moyenne_generale'] >= 14) Bien
                    @elseif($bilan['moyenne_generale'] >= 12) Assez Bien
                    @elseif($bilan['moyenne_generale'] >= 10) Passable
                    @else Non Admis @endif
                </span>
            </div>
            @endif
        </div>
    </div>
    @else
    <div class="no-grades"><h3>Aucune note disponible</h3><p>Aucune note n'a été enregistrée pour ce semestre.</p></div>
    @endif

    <div class="footer">Document généré le {{ $date_edition }} - Ce relevé est établi à titre informatif</div>
</div>
</body>

</html>