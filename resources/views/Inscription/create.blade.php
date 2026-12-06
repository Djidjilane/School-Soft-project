<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Inscription</title>
    
    <!-- CSS Local -->
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #e9ecef; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; transition: background 0.3s; }
        .btn:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #1e7e34; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #495057; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px; transition: border-color 0.3s; }
        .form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 2px rgba(0,123,255,0.25); }
        .row { display: flex; flex-wrap: wrap; margin: 0 -10px; }
        .col-md-6 { flex: 0 0 50%; padding: 0 10px; }
        .col-md-4 { flex: 0 0 33.333%; padding: 0 10px; }
        .card { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 4px; padding: 20px; margin-bottom: 20px; }
        .card-header { background: #e9ecef; padding: 10px 15px; margin: -20px -20px 15px -20px; border-bottom: 1px solid #dee2e6; }
        .text-danger { color: #dc3545; font-size: 12px; margin-top: 5px; }
        .alert { padding: 10px 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
        .alert-warning { color: #856404; background-color: #fff3cd; border-color: #ffeaa7; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
        .badge { display: inline-block; padding: 4px 8px; font-size: 12px; font-weight: 600; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: 4px; }
        .bg-secondary { background-color: #6c757d; color: white; }
        .bg-success { background-color: #28a745; color: white; }
        .bg-danger { background-color: #dc3545; color: white; }
        .verification-box { margin-top: 20px; padding: 15px; border-radius: 5px; background: #f8f9fa; border-left: 4px solid #007bff; }
        .loading { display: inline-block; width: 20px; height: 20px; border: 3px solid #f3f3f3; border-top: 3px solid #3498db; border-radius: 50%; animation: spin 1s linear infinite; margin-right: 10px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @media (max-width: 768px) { .col-md-6, .col-md-4 { flex: 0 0 100%; } .container { padding: 15px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Nouvelle Inscription</h1>
            <a href="{{ route('inscription.index') }}" class="btn btn-secondary">
                ← Retour à la liste
            </a>
        </div>

        <!-- Messages d'alerte -->
        @if(session('error'))
            <div class="alert alert-danger">
                <strong>❌ Erreur :</strong> {{ session('error') }}
            </div>
        @endif
        
        @if(session('warning'))
            <div class="alert alert-warning">
                <strong>Attention :</strong> {{ session('warning') }}
                @if(session('details'))
                    <div style="margin-top: 10px; font-size: 0.9em;">
                        @if(isset(session('details')['formation_actuelle']))
                            <p><strong>Formation actuelle :</strong> {{ session('details')['formation_actuelle'] }}</p>
                        @endif
                        @if(isset(session('details')['formation_cible']))
                            <p><strong>Formation cible :</strong> {{ session('details')['formation_cible'] }}</p>
                        @endif
                        @if(isset(session('details')['pourcentage_valide']))
                            <p><strong>UE validées :</strong> {{ number_format(session('details')['pourcentage_valide'], 1) }}% (70% requis)</p>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <form action="{{ route('inscription.store') }}" method="POST" id="inscriptionForm">
            @csrf

            <!-- Type d'inscription -->
            <div class="form-group">
                <label for="etat">Type d'inscription *</label>
                <select name="etat" id="etat" class="form-control" required>
                    <option value="nouveau">Nouvelle inscription (passage classe supérieure)</option>
                    <option value="redoublement">Redoublement</option>
                    <option value="reprise">Reprise d'études</option>
                </select>
            </div>

            <!-- Sélection de l'étudiant -->
            <div class="form-group">
                <label for="idEtudiant">Étudiant *</label>
                <select name="idEtudiant" id="idEtudiant" class="form-control select2" required>
                    <option value="">Sélectionnez un étudiant</option>
                    @foreach($etudiants as $etudiant)
                        <option value="{{ $etudiant->id }}" 
                            data-nom="{{ $etudiant->nom }}"
                            data-prenom="{{ $etudiant->prénom }}"
                            data-matricule="{{ $etudiant->matricule }}"
                            data-email="{{ $etudiant->email ?? '' }}"
                            data-telephone="{{ $etudiant->telephone ?? '' }}">
                            {{ $etudiant->nom }} {{ $etudiant->prénom }} 
                            @if($etudiant->matricule)
                                ({{ $etudiant->matricule }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sélection de la formation -->
            <div class="form-group">
                <label for="idFormation">Formation *</label>
                <select name="idFormation" id="idFormation" class="form-control" required>
                    <option value="">Sélectionnez une formation</option>
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}" 
                            data-cycle="{{ $formation->cycle }}"
                            data-niveau="{{ $formation->niveau }}">
                            {{ $formation->désignation }} ({{ $formation->cycle }} {{ $formation->niveau }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Informations sur les formations -->
            <div id="info-formations" class="card" style="display: none; margin-top: 15px;">
                <div class="card-header">
                    <h5>Comparaison des formations</h5>
                </div>
                <div class="card-body">
                    <div id="formation-comparison"></div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_inscription">Date d'Inscription *</label>
                        <input type="date" name="date_inscription" id="date_inscription" 
                               class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="année_scolaire">Année Scolaire *</label>
                        <input type="text" name="année_scolaire" id="année_scolaire" 
                               class="form-control" value="{{ date('Y') }}-{{ date('Y')+1 }}" 
                               required >
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="modalité_paiement">Modalité de Paiement *</label>
                        <select name="modalité_paiement" id="modalité_paiement" class="form-control" required>
                            <option value="">Sélectionnez une modalité</option>
                            <option value="Payant">Payant</option>
                            <option value="Bourse">Bourse</option>
                            <option value="Demi_Bourse">Demi Bourse</option>
                        </select>
                    </div>
                </div>
               <!-- <div class="col-md-6">
                    <div class="form-group">
                        <label for="etat">État *</label>
                        <select name="etat" id="etat" class="form-control" required>
                            <option value="En Cours" selected>En Cours</option>
                            <option value="Passe">Passé</option>
                            <option value="Redouble">Redouble</option>
                        </select>
                    </div>
                </div>-->
            </div>

            <!-- Vérification d'éligibilité -->
            <div class="verification-box" id="verification-box" style="display: none;">
                <h4>🔍 Vérification d'éligibilité</h4>
                <div id="verification-content">
                    <!-- Le contenu sera chargé dynamiquement -->
                </div>
            </div>

            <!-- Informations de l'étudiant 
            <div class="card" id="etudiantInfo" style="display: none; margin-top: 20px;">
                <div class="card-header">
                    <h5>👤 Informations de l'Étudiant</h5>
                </div>
                <div class="card-body">
                    <div id="etudiantDetails"></div>
                </div>
            </div>-->

            <!-- Boutons -->
            <div class="form-group" style="margin-top: 30px; text-align: center;">
                <button type="submit" class="btn btn-success" id="submitBtn" style="padding: 12px 30px; font-size: 16px;">
                    💾 Créer l'Inscription
                </button>
                <a href="{{ route('inscription.index') }}" class="btn btn-secondary" style="margin-left: 10px;">
                    ❌ Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- JavaScript -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    
    @push('scripts') 
    <script>
document.addEventListener('DOMContentLoaded', function () {

    console.log('DOM chargé');

    if (typeof jQuery === 'undefined') {
        console.error('jQuery non chargé');
        return;
    }

    if (typeof $.fn.select2 === 'undefined') {
        console.error('Select2 non chargé');
        return;
    }

    console.log('jQuery & Select2 OK');

    // Initialisation Select2
    $('#idEtudiant, #idFormation').select2({
        width: '100%'
    });

    const formationSelect = $('#idFormation');
    const ueSelect = $('#ue_id');
    const ecueSelect = $('#ecue_id');

    // ================= FORMATION → UE =================
    formationSelect.on('change', function () {

        const formationId = this.value;
        console.log('Formation ID:', formationId);

        ueSelect.prop('disabled', true);
        ecueSelect.prop('disabled', true);

        ueSelect.html('<option value="">Choisir une UE</option>');
        ecueSelect.html('<option value="">Choisir un ECUE</option>');

        if (!formationId) return;

        ueSelect.prop('disabled', false);
        ueSelect.html('<option value="">Chargement...</option>');

        $.ajax({
            url: `/ues/${formationId}`,
            type: 'GET',
            dataType: 'json',
            success: function (data) {

                ueSelect.html('<option value="">Choisir une UE</option>');

                if (data.length === 0) {
                    ueSelect.append('<option value="">Aucune UE disponible</option>');
                    return;
                }

                data.forEach(ue => {
                    ueSelect.append(
                        `<option value="${ue.id}">${ue.nom ?? ue.text}</option>`
                    );
                });
            },
            error: function (xhr) {
                console.error('Erreur UEs:', xhr.responseText);
                ueSelect.html('<option value="">Erreur de chargement</option>');
            }
        });
    });

    // ================= UE → ECUE =================
    ueSelect.on('change', function () {

        const ueId = this.value;
        console.log('UE ID:', ueId);

        ecueSelect.prop('disabled', true);
        ecueSelect.html('<option value="">Choisir un ECUE</option>');

        if (!ueId) return;

        ecueSelect.prop('disabled', false);
        ecueSelect.html('<option value="">Chargement...</option>');

        $.ajax({
            url: `/ecues/${ueId}`,
            type: 'GET',
            dataType: 'json',
            success: function (data) {

                ecueSelect.html('<option value="">Choisir un ECUE</option>');

                if (data.length === 0) {
                    ecueSelect.append('<option value="">Aucun ECUE disponible</option>');
                    return;
                }

                data.forEach(ecue => {
                    ecueSelect.append(
                        `<option value="${ecue.id}">${ecue.nom ?? ecue.text}</option>`
                    );
                });
            },
            error: function (xhr) {
                console.error('Erreur ECUE:', xhr.responseText);
                ecueSelect.html('<option value="">Erreur de chargement</option>');
            }
        });
    });

});
// Écouter les changements sur les sélecteurs
function checkEligibility() {
    const etudiantId = $('#idEtudiant').val();
    const formationId = $('#idFormation').val();
    const typeInscription = $('#etat').val(); // champ "Type d'inscription"

    if (etudiantId && formationId && typeInscription) {
        // Afficher le loader
        $('#verification-content').html('<div class="loading"></div> Vérification en cours...');
        $('#verification-box').show();

        $.ajax({
            url: '{{ route("verifier.eligibilite") }}',
            type: 'POST',
            data: {
                idEtudiant: etudiantId,
                idFormation: formationId,
                type_inscription: typeInscription,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#verification-content').html(response);
            },
            error: function(xhr) {
                $('#verification-content').html(
                    '<div class="alert alert-danger">Erreur lors de la vérification. Code : ' + xhr.status + '</div>'
                );
            }
        });
    } else {
        $('#verification-box').hide();
    }
}

// Attacher l'événement aux trois sélecteurs
$('#idEtudiant, #idFormation, #etat').on('change', checkEligibility);

// Déclencher une première vérification si les champs sont pré-remplis
checkEligibility();
</script>

@endpush
</body>
</html>