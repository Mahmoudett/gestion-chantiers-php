// Confirmation avant suppression
document.addEventListener('DOMContentLoaded', function() {
    const deleteBtns = document.querySelectorAll('.btn-danger');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            if(!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });
});

// Afficher un message si paramètre success dans l'URL
const urlParams = new URLSearchParams(window.location.search);
if(urlParams.has('success')) {
    alert('✅ Opération réussie !');
}