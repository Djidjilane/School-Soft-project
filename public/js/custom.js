// Fonctions utilitaires pour Select2
function initializeSelect2() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
        // Initialisation de base pour tous les selects avec classe select2
        jQuery('.select2').each(function() {
            if (!jQuery(this).hasClass('select2-hidden-accessible')) {
                jQuery(this).select2({
                    placeholder: "Sélectionnez une option...",
                    allowClear: true,
                    width: '100%',
                    language: {
                        noResults: function() {
                            return "Aucun résultat trouvé";
                        },
                        searching: function() {
                            return "Recherche...";
                        }
                    }
                });
            }
        });
    } else {
        console.warn('Select2 non chargé, réessayez dans 100ms');
        setTimeout(initializeSelect2, 100);
    }
}

// Fallback si Select2 n'est pas disponible
function initializeNativeSelect() {
    var selectElements = document.querySelectorAll('.select2');
    selectElements.forEach(function(select) {
        // Ajouter une recherche basique
        var wrapper = document.createElement('div');
        wrapper.className = 'native-select-wrapper';
        
        var searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.placeholder = 'Rechercher...';
        searchInput.className = 'native-search-input';
        
        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(searchInput);
        wrapper.appendChild(select);
        
        searchInput.addEventListener('input', function() {
            var filter = this.value.toLowerCase();
            var options = select.options;
            
            for (var i = 0; i < options.length; i++) {
                var text = options[i].text.toLowerCase();
                options[i].style.display = text.includes(filter) ? '' : 'none';
            }
        });
    });
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function() {
    // Essayer d'initialiser Select2
    if (typeof jQuery !== 'undefined') {
        jQuery(document).ready(function($) {
            initializeSelect2();
        });
    } else {
        // Fallback vers le select natif
        initializeNativeSelect();
    }
});

// Gestion des erreurs de chargement des scripts
window.addEventListener('error', function(e) {
    if (e.target.tagName === 'SCRIPT') {
        console.error('Erreur de chargement du script:', e.target.src);
        // Activer le fallback
        initializeNativeSelect();
    }
});