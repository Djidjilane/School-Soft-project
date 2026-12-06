<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Inscription</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 24px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
            margin-left: 10px;
        }

        .btn:hover {
            background: #0056b3;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #1e7e34;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-info {
            background: #17a2b8;
        }

        .btn-info:hover {
            background: #138496;
        }

        .card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .card-header {
            background: #e9ecef;
            padding: 10px 15px;
            margin: -20px -20px 15px -20px;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-box {
            background: white;
            padding: 15px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .info-value {
            color: #212529;
            font-size: 16px;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 4px;
            color: white;
        }

        .bg-primary { background-color: #007bff; }
        .bg-success { background-color: #28a745; }
        .bg-warning { background-color: #ffc107; color: #212529; }
        .bg-danger { background-color: #dc3545; }
        .bg-info { background-color: #17a2b8; }
        .bg-secondary { background-color: #6c757d; }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .btn {
                margin-left: 0;
                margin-bottom: 10px;
                text-align: center;
            }
        }

        /* Styles pour l'impression */
        @media print {
            .btn, .actions, .no-print {
                display: none !important;
            }
            
            .container {
                box-shadow: none;
                padding: 0;
            }
            
            body {
                background: white;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Détails de l'Inscription #{{ $inscription->id }}</h1>
            <div class="actions">
                <a href="{{ route('inscription.index') }}" class="btn btn-secondary">
                    ← Retour à la liste
                </a>
                <a href="{{ route('inscription.edit', $inscription->id) }}" class="btn btn-warning">
                    ✏️ Modifier
                </a>
              
                <form action="{{ route('inscription.destroy', $inscription->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
        </div>

        <!-- Informations principales -->
        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">Date d'Inscription</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($inscription->date_inscription)->format('d/m/Y') }}</div>
            </div>
            
            <div class="info-box">
                <div class="info-label">Année Scolaire</div>
                <div class="info-value">
                    <span class="badge bg-info">{{ $inscription->année_scolaire }}</span>
                </div>
            </div>
            
            <div class="info-box">
                <div class="info-label">Modalité de Paiement</div>
                <div class="info-value">
                    @php
                        $badgeClass = [
                            'Payant' => 'bg-success',
                            'Bourse' => 'bg-warning',
                            'Demi_Bourse' => 'bg-secondary'
                        ][$inscription->modalité_paiement] ?? 'bg-secondary';
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $inscription->modalité_paiement }}
                    </span>
                </div>
            </div>
            
            <div class="info-box">
                <div class="info-label">État</div>
                <div class="info-value">
                    @php
                        $etatClass = [
                            'En Cours' => 'bg-primary',
                            'Passe' => 'bg-success',
                            'Redouble' => 'bg-danger'
                        ][$inscription->etat] ?? 'bg-secondary';
                    @endphp
                    <span class="badge {{ $etatClass }}">
                        {{ $inscription->etat }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Informations de l'étudiant -->
        <div class="card">
            <div class="card-header">
                👤 Informations de l'Étudiant
            </div>
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Nom Complet</div>
                    <div class="info-value">{{ $inscription->etudiant->nom }} {{ $inscription->etudiant->prenom }}</div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        @if($inscription->etudiant->email)
                            <a href="mailto:{{ $inscription->etudiant->email }}">{{ $inscription->etudiant->email }}</a>
                        @else
                            <span style="color: #6c757d;">Non renseigné</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Téléphone</div>
                    <div class="info-value">
                        @if($inscription->etudiant->telephone)
                            <a href="tel:{{ $inscription->etudiant->telephone }}">{{ $inscription->etudiant->telephone }}</a>
                        @else
                            <span style="color: #6c757d;">Non renseigné</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Matricule</div>
                    <div class="info-value">
                        @if($inscription->etudiant->matricule)
                            <span class="badge bg-secondary">{{ $inscription->etudiant->matricule }}</span>
                        @else
                            <span style="color: #6c757d;">Non renseigné</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Date de Naissance</div>
                    <div class="info-value">
                        @if($inscription->etudiant->date_naissance)
                            {{ \Carbon\Carbon::parse($inscription->etudiant->date_naissance)->format('d/m/Y') }}
                        @else
                            <span style="color: #6c757d;">Non renseigné</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Adresse</div>
                    <div class="info-value">
                        @if($inscription->etudiant->adresse)
                            {{ $inscription->etudiant->adresse }}
                        @else
                            <span style="color: #6c757d;">Non renseigné</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de la formation -->
        <div class="card">
            <div class="card-header">
                📚 Informations de la Formation
            </div>
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Désignation</div>
                    <div class="info-value">{{ $inscription->formation->désignation }}</div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Filière</div>
                    <div class="info-value">
                        @if($inscription->formation->filiere)
                            {{ $inscription->formation->filiere }}
                        @else
                            <span style="color: #6c757d;">Non spécifiée</span>
                        @endif
                    </div>
                </div>
                
                <div class="info-box">
                    <div class="info-label">Niveau</div>
                    <div class="info-value">
                        @if($inscription->formation->niveau)
                            <span class="badge bg-info">{{ $inscription->formation->niveau }}</span>
                        @else
                            <span style="color: #6c757d;">Non spécifié</span>
                        @endif
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Notes de l'étudiant -->

        <!-- Actions supplémentaires 
        <div class="actions no-print">
            <a href="{{ route('etudiant.show', $inscription->etudiant->id) }}" class="btn btn-info">
                👤 Voir le profil étudiant
            </a>
            <a href="{{ route('formation.show', $inscription->formation->id) }}" class="btn btn-info">
                📚 Voir les détails de la formation
            </a>-->
            <button onclick="window.print()" class="btn btn-secondary">
                🖨️ Imprimer
            </button>
        </div>
    </div>

    <script>
        // Confirmation de suppression
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('form[action*="destroy"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cette inscription ? Cette action est irréversible.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>