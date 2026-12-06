{{-- resources/views/inscriptions/partials/verification.blade.php --}}
@if($resultat['success'])
    @if($resultat['eligible'])
        <div class="alert alert-success">
            <h5>✅ {{ $resultat['message'] }}</h5>
            
            @if(!empty($resultat['details']))
                <div style="margin-top: 10px; padding: 10px; background: rgba(255,255,255,0.5); border-radius: 4px;">
                    {{-- ... détails ... --}}
                </div>
            @endif
        </div>
        
        <script>
            // Mettre à jour l'état recommandé et activer le bouton
            document.getElementById('etat').value = '{{ $resultat['etat_recommande'] }}';
            
            // Réactiver le bouton et mettre à jour son texte
            var submitBtn = document.getElementById('submitBtn');
            setTimeout(() => { submitBtn.disabled = false; }, 300);            submitBtn.innerHTML = '💾 Créer l\'inscription';
            submitBtn.classList.remove('btn-danger');
            submitBtn.classList.add('btn-success');
        </script>
        
    @else
        <div class="alert alert-danger">
            <h5>{{ $resultat['message'] }}</h5>
            
            @if(!empty($resultat['details']))
                <div style="margin-top: 10px; padding: 10px; background: rgba(255,255,255,0.3); border-radius: 4px;">
                    {{-- ... détails ... --}}
                </div>
            @endif
        </div>
        
        <script>
            // Désactiver le bouton et changer son apparence
            var submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '❌ Inscription non autorisée';
            submitBtn.classList.remove('btn-success');
            submitBtn.classList.add('btn-danger');
        </script>
    @endif
    
@else
    <div class="alert alert-warning">
        <h5>⚠️ Échec de la vérification</h5>
        <p>{{ $resultat['message'] ?? 'Erreur inconnue' }}</p>
    </div>
    
    <script>
        // Désactiver le bouton en cas d'erreur générale
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = '❌ Erreur de vérification';
    </script>
@endif